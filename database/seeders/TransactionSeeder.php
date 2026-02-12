<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StokBarang;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'pelanggan')->orderBy('id')->get();
        if ($customers->isEmpty()) {
            $customers = User::orderBy('id')->get();
        }

        $products = Product::orderBy('id')->get();

        if ($customers->isEmpty() || $products->isEmpty()) {
            return;
        }

        $now = Carbon::now();
        $productsCount = $products->count();
        $customersCount = $customers->count();

        for ($day = 0; $day < 30; $day++) {
            $transactionDate = $now->copy()
                ->subDays($day)
                ->setTime(10 + ($day % 8), ($day * 7) % 60, 0);

            $scenario = $day % 4;

            $metodePembayaran = match ($scenario) {
                0, 1 => 'cash',
                default => 'midtrans',
            };

            $statusPembayaran = match ($scenario) {
                0, 2 => 'paid',
                1 => 'pending',
                default => 'failed',
            };

            $tipePengiriman = $metodePembayaran === 'cash' ? 'pickup' : 'delivery';

            $statusPengiriman = $statusPembayaran !== 'paid'
                ? 'menunggu'
                : ($tipePengiriman === 'pickup'
                    ? 'selesai'
                    : ($day >= 14 ? 'selesai' : ($day >= 3 ? 'dikirim' : 'dikemas')));

            $kodeTransaksi = 'DEMO-TRX-'.$transactionDate->format('Ymd').'-'.str_pad((string) ($day + 1), 3, '0', STR_PAD_LEFT);

            $customer = $customers[$day % $customersCount];

            $alamatPengiriman = $tipePengiriman === 'pickup'
                ? 'Ambil di Toko'
                : ($customer->alamat ?: 'Jl. Demo No. '.($day + 1).', Jakarta');

            $resi = null;
            if (
                $tipePengiriman === 'delivery'
                && $statusPembayaran === 'paid'
                && in_array($statusPengiriman, ['dikirim', 'selesai'], true)
            ) {
                $resi = 'RESI-DEMO-'.$transactionDate->format('Ymd').'-'.str_pad((string) ($day + 1), 3, '0', STR_PAD_LEFT);
            }

            $items = [];
            $totalHarga = 0.0;

            $itemCount = 2 + ($day % 3);
            for ($i = 0; $i < $itemCount; $i++) {
                $product = $products[($day * 3 + $i * 7) % $productsCount];

                $qtyWanted = 1 + (($day + $i) % 3);
                $qty = $qtyWanted;

                if ($statusPembayaran === 'paid') {
                    $freshProduct = Product::find($product->id);
                    $available = (int) ($freshProduct?->availableStock() ?? 0);

                    if ($available <= 0) {
                        continue;
                    }

                    $qty = min($qtyWanted, $available);
                }

                $hargaSatuan = (float) $product->harga;
                $subtotal = $hargaSatuan * $qty;

                $items[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ];

                $totalHarga += $subtotal;
            }

            if ($totalHarga <= 0 || $items === []) {
                continue;
            }

            $ongkir = $tipePengiriman === 'pickup' ? 0 : 5000;
            $totalBayar = $totalHarga + $ongkir;

            $transaction = Transaction::firstOrCreate(
                ['kode_transaksi' => $kodeTransaksi],
                [
                    'user_id' => $customer->id,
                    'tanggal_transaksi' => $transactionDate,
                    'total_harga' => $totalHarga,
                    'ongkir' => $ongkir,
                    'total_bayar' => $totalBayar,
                    'metode_pembayaran' => $metodePembayaran,
                    'tipe_pengiriman' => $tipePengiriman,
                    'status_pembayaran' => $statusPembayaran,
                    'status_pengiriman' => $statusPengiriman,
                    'alamat_pengiriman' => $alamatPengiriman,
                    'resi_pengiriman' => $resi,
                ]
            );

            DB::table('transactions')
                ->where('id', $transaction->id)
                ->update([
                    'created_at' => $transactionDate,
                    'updated_at' => $transactionDate,
                ]);

            if ($transaction->transactionDetails()->exists()) {
                continue;
            }

            foreach ($items as $item) {
                $detail = TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);

                DB::table('transaction_details')
                    ->where('id', $detail->id)
                    ->update([
                        'created_at' => $transactionDate,
                        'updated_at' => $transactionDate,
                    ]);

                if ($statusPembayaran !== 'paid') {
                    continue;
                }

                $freshProduct = Product::find($item['product_id']);
                if ($freshProduct) {
                    $freshProduct->consumeStock($item['qty'], $transactionDate);
                }

                $keterangan = 'Penjualan - '.$kodeTransaksi;
                $exists = StokBarang::where('product_id', $item['product_id'])
                    ->where('tipe', 'keluar')
                    ->where('keterangan', $keterangan)
                    ->exists();

                if (! $exists) {
                    StokBarang::create([
                        'product_id' => $item['product_id'],
                        'tipe' => 'keluar',
                        'jumlah' => $item['qty'],
                        'keterangan' => $keterangan,
                        'tanggal' => $transactionDate,
                    ]);
                }
            }
        }

        $seedTopProducts = Product::query()
            ->whereHas('suppliers')
            ->orderBy('id')
            ->limit(12)
            ->get();

        if ($seedTopProducts->isNotEmpty()) {
            $criticalTargets = Product::query()
                ->whereHas('suppliers')
                ->whereDoesntHave('batches', function ($q) {
                    $q->whereNotNull('purchase_id');
                })
                ->orderBy('id')
                ->limit(3)
                ->get();

            if ($criticalTargets->isEmpty()) {
                $criticalTargets = $seedTopProducts->take(3)->values();
            }

            $realisticTargets = $seedTopProducts->reject(function ($p) use ($criticalTargets) {
                return $criticalTargets->contains('id', $p->id);
            })->values();

            $periodDays = 14;
            $periodStart = Carbon::now()->subDays($periodDays - 1)->startOfDay();

            foreach ($criticalTargets as $productIndex => $product) {
                $dailySales = [];
                for ($d = 0; $d < $periodDays; $d++) {
                    $dailySales[] = 4 + (($d + (int) $product->id + $productIndex) % 3);
                }

                $targetRemaining = 2;
                $initialQty = array_sum($dailySales) + $targetRemaining;

                $receiveAt = $periodStart->copy()->setTime(8, 30, 0)->addMinutes($productIndex * 7);
                $freshProduct = Product::find($product->id);
                if ($freshProduct) {
                    if (Schema::hasTable('product_batches')) {
                        ProductBatch::where('product_id', $freshProduct->id)->delete();
                    }

                    Product::whereKey($freshProduct->id)->update(['stok' => $initialQty]);
                    $freshProduct->refresh();
                }

                $keteranganMasuk = 'Restock Demo - DEMO-CRIT-P'.$product->id;
                $existsMasuk = StokBarang::where('product_id', $product->id)
                    ->where('tipe', 'masuk')
                    ->where('keterangan', $keteranganMasuk)
                    ->exists();

                if (! $existsMasuk) {
                    StokBarang::create([
                        'product_id' => $product->id,
                        'tipe' => 'masuk',
                        'jumlah' => $initialQty,
                        'keterangan' => $keteranganMasuk,
                        'tanggal' => $receiveAt,
                    ]);
                }

                for ($d = 0; $d < $periodDays; $d++) {
                    $transactionDate = $periodStart->copy()->addDays($d)->setTime(12, ($d * 11) % 60, 0);
                    $kodeTransaksi = 'DEMO-CRIT-'.$product->id.'-'.$transactionDate->format('Ymd');
                    $qtySold = (int) $dailySales[$d];

                    $customer = $customers[($d + $productIndex) % $customersCount];
                    $hargaSatuan = (float) $product->harga;
                    $subtotal = $hargaSatuan * $qtySold;

                    $transaction = Transaction::updateOrCreate(
                        ['kode_transaksi' => $kodeTransaksi],
                        [
                            'user_id' => $customer->id,
                            'tanggal_transaksi' => $transactionDate,
                            'total_harga' => $subtotal,
                            'ongkir' => 0,
                            'total_bayar' => $subtotal,
                            'metode_pembayaran' => 'cash',
                            'tipe_pengiriman' => 'pickup',
                            'status_pembayaran' => 'paid',
                            'status_pengiriman' => 'selesai',
                            'alamat_pengiriman' => 'Ambil di Toko',
                            'resi_pengiriman' => null,
                        ]
                    );

                    DB::table('transactions')
                        ->where('id', $transaction->id)
                        ->update([
                            'created_at' => $transactionDate,
                            'updated_at' => $transactionDate,
                        ]);

                    $detail = TransactionDetail::updateOrCreate(
                        [
                            'transaction_id' => $transaction->id,
                            'product_id' => $product->id,
                        ],
                        [
                            'qty' => $qtySold,
                            'harga_satuan' => $hargaSatuan,
                            'subtotal' => $subtotal,
                        ]
                    );

                    DB::table('transaction_details')
                        ->where('id', $detail->id)
                        ->update([
                            'created_at' => $transactionDate,
                            'updated_at' => $transactionDate,
                        ]);

                    $freshProduct = Product::find($product->id);
                    if ($freshProduct) {
                        $available = $freshProduct->availableStock($transactionDate);
                        if ($available < $qtySold) {
                            $delta = $qtySold - $available;
                            $freshProduct->receiveManualStock($delta + 5, null, $transactionDate->copy()->subMinutes(5));
                        }

                        $freshProduct->consumeStock($qtySold, $transactionDate);
                    }

                    $keterangan = 'Penjualan - '.$kodeTransaksi;
                    $exists = StokBarang::where('product_id', $product->id)
                        ->where('tipe', 'keluar')
                        ->where('keterangan', $keterangan)
                        ->exists();

                    if (! $exists) {
                        StokBarang::create([
                            'product_id' => $product->id,
                            'tipe' => 'keluar',
                            'jumlah' => $qtySold,
                            'keterangan' => $keterangan,
                            'tanggal' => $transactionDate,
                        ]);
                    }
                }
            }

            $transactionsPerDay = 4;
            for ($d = 0; $d < $periodDays; $d++) {
                for ($t = 0; $t < $transactionsPerDay; $t++) {
                    $transactionDate = $periodStart->copy()
                        ->addDays($d)
                        ->setTime(9 + ($t % 9), (($d * 13) + ($t * 7)) % 60, 0);

                    $kodeTransaksi = 'DEMO-REAL-'.$transactionDate->format('Ymd').'-'.str_pad((string) ($t + 1), 2, '0', STR_PAD_LEFT);
                    $customer = $customers[($d + $t) % $customersCount];

                    $items = [];
                    $totalHarga = 0.0;

                    $itemCount = 1 + (($d + $t) % 3);
                    for ($i = 0; $i < $itemCount; $i++) {
                        $candidate = $realisticTargets->isNotEmpty()
                            ? $realisticTargets[(($d * 5) + ($t * 3) + ($i * 7)) % max(1, $realisticTargets->count())]
                            : $seedTopProducts[(($d * 5) + ($t * 3) + ($i * 7)) % $seedTopProducts->count()];

                        $freshCandidate = Product::find($candidate->id);
                        if (! $freshCandidate) {
                            continue;
                        }

                        $qtyWanted = 1 + (($d + $t + $i) % 4);
                        $available = $freshCandidate->availableStock($transactionDate);
                        if ($available <= 0) {
                            continue;
                        }

                        $qty = min($qtyWanted, $available);
                        if ($qty <= 0) {
                            continue;
                        }

                        $hargaSatuan = (float) $freshCandidate->harga;
                        $subtotal = $hargaSatuan * $qty;

                        $items[] = [
                            'product_id' => $freshCandidate->id,
                            'qty' => $qty,
                            'harga_satuan' => $hargaSatuan,
                            'subtotal' => $subtotal,
                        ];

                        $totalHarga += $subtotal;
                    }

                    if ($totalHarga <= 0 || $items === []) {
                        continue;
                    }

                    $transaction = Transaction::updateOrCreate(
                        ['kode_transaksi' => $kodeTransaksi],
                        [
                            'user_id' => $customer->id,
                            'tanggal_transaksi' => $transactionDate,
                            'total_harga' => $totalHarga,
                            'ongkir' => 0,
                            'total_bayar' => $totalHarga,
                            'metode_pembayaran' => 'cash',
                            'tipe_pengiriman' => 'pickup',
                            'status_pembayaran' => 'paid',
                            'status_pengiriman' => 'selesai',
                            'alamat_pengiriman' => 'Ambil di Toko',
                            'resi_pengiriman' => null,
                        ]
                    );

                    DB::table('transactions')
                        ->where('id', $transaction->id)
                        ->update([
                            'created_at' => $transactionDate,
                            'updated_at' => $transactionDate,
                        ]);

                    foreach ($items as $item) {
                        $detail = TransactionDetail::updateOrCreate(
                            [
                                'transaction_id' => $transaction->id,
                                'product_id' => $item['product_id'],
                            ],
                            [
                                'qty' => $item['qty'],
                                'harga_satuan' => $item['harga_satuan'],
                                'subtotal' => $item['subtotal'],
                            ]
                        );

                        DB::table('transaction_details')
                            ->where('id', $detail->id)
                            ->update([
                                'created_at' => $transactionDate,
                                'updated_at' => $transactionDate,
                            ]);

                        $freshProduct = Product::find($item['product_id']);
                        if ($freshProduct) {
                            $available = $freshProduct->availableStock($transactionDate);
                            if ($available < $item['qty']) {
                                $delta = $item['qty'] - $available;
                                $freshProduct->receiveManualStock($delta + 3, null, $transactionDate->copy()->subMinutes(3));
                            }

                            $freshProduct->consumeStock($item['qty'], $transactionDate);
                        }

                        $keterangan = 'Penjualan - '.$kodeTransaksi;
                        $exists = StokBarang::where('product_id', $item['product_id'])
                            ->where('tipe', 'keluar')
                            ->where('keterangan', $keterangan)
                            ->exists();

                        if (! $exists) {
                            StokBarang::create([
                                'product_id' => $item['product_id'],
                                'tipe' => 'keluar',
                                'jumlah' => $item['qty'],
                                'keterangan' => $keterangan,
                                'tanggal' => $transactionDate,
                            ]);
                        }
                    }
                }
            }
        }

        $restockProducts = Product::query()
            ->whereHas('suppliers')
            ->orderBy('id')
            ->limit(6)
            ->get();

        if ($restockProducts->isEmpty()) {
            return;
        }

        $restockDateBase = Carbon::now()->setTime(14, 0, 0);
        $desiredStocks = [1, 1, 2, 2, 3, 3];
        $qtySoldTargets = [18, 12, 9, 6, 4, 3];

        foreach ($restockProducts as $index => $product) {
            $transactionDate = $restockDateBase->copy()->subDays($index + 1);
            $kodeTransaksi = 'DEMO-RESTOCK-'.$transactionDate->format('Ymd').'-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);

            $customer = $customers[$index % $customersCount];

            $transaction = Transaction::firstOrCreate(
                ['kode_transaksi' => $kodeTransaksi],
                [
                    'user_id' => $customer->id,
                    'tanggal_transaksi' => $transactionDate,
                    'total_harga' => 0,
                    'ongkir' => 0,
                    'total_bayar' => 0,
                    'metode_pembayaran' => 'cash',
                    'tipe_pengiriman' => 'pickup',
                    'status_pembayaran' => 'paid',
                    'status_pengiriman' => 'selesai',
                    'alamat_pengiriman' => 'Ambil di Toko',
                    'resi_pengiriman' => null,
                ]
            );

            DB::table('transactions')
                ->where('id', $transaction->id)
                ->update([
                    'created_at' => $transactionDate,
                    'updated_at' => $transactionDate,
                ]);

            if (! $transaction->transactionDetails()->exists()) {
                $freshProduct = Product::find($product->id);
                $available = (int) ($freshProduct?->stok ?? 0);
                $qtyTarget = (int) $qtySoldTargets[$index];

                if ($available < $qtyTarget) {
                    $delta = $qtyTarget - $available;
                    $freshProduct?->receiveManualStock($delta, null, $transactionDate);

                    $keteranganMasuk = 'Penyesuaian Demo - '.$kodeTransaksi;
                    $existsMasuk = StokBarang::where('product_id', $product->id)
                        ->where('tipe', 'masuk')
                        ->where('keterangan', $keteranganMasuk)
                        ->exists();

                    if (! $existsMasuk) {
                        StokBarang::create([
                            'product_id' => $product->id,
                            'tipe' => 'masuk',
                            'jumlah' => $delta,
                            'keterangan' => $keteranganMasuk,
                            'tanggal' => $transactionDate,
                        ]);
                    }
                }

                $qtySold = $qtyTarget;

                $hargaSatuan = (float) $product->harga;
                $subtotal = $hargaSatuan * $qtySold;

                $detail = TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $qtySold,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ]);

                DB::table('transaction_details')
                    ->where('id', $detail->id)
                    ->update([
                        'created_at' => $transactionDate,
                        'updated_at' => $transactionDate,
                    ]);

                $freshProduct?->consumeStock($qtySold, $transactionDate);

                $keterangan = 'Penjualan - '.$kodeTransaksi;
                $exists = StokBarang::where('product_id', $product->id)
                    ->where('tipe', 'keluar')
                    ->where('keterangan', $keterangan)
                    ->exists();

                if (! $exists) {
                    StokBarang::create([
                        'product_id' => $product->id,
                        'tipe' => 'keluar',
                        'jumlah' => $qtySold,
                        'keterangan' => $keterangan,
                        'tanggal' => $transactionDate,
                    ]);
                }
            }

            if (! Schema::hasTable('product_batches')) {
                $desired = (int) $desiredStocks[$index];
                Product::whereKey($product->id)->update([
                    'stok' => DB::raw('LEAST(stok, '.$desired.')'),
                ]);
            }
        }

        $smartRestockProducts = Product::query()
            ->orderBy('id')
            ->limit(6)
            ->get();

        if ($smartRestockProducts->isEmpty()) {
            return;
        }

        $fallbackSupplier = Supplier::orderBy('id')->first();
        $smartDateBase = Carbon::now()->setTime(15, 0, 0);
        $smartDesiredStocks = [1, 1, 2, 2, 3, 3];
        $smartQtySoldTargets = [22, 16, 12, 9, 6, 4];

        foreach ($smartRestockProducts as $i => $product) {
            if ($fallbackSupplier && ! $product->suppliers()->exists()) {
                $product->suppliers()->attach($fallbackSupplier->id, [
                    'hpp' => round(max(1000, ((float) $product->harga) * 0.7), 2),
                    'min_order' => 10,
                    'delivery_days' => 3,
                ]);
            }

            $transactionDate = $smartDateBase->copy()->subDays($i + 1);
            $kodeTransaksi = 'DEMO-SMARTRESTOCK-P'.$product->id;
            $qtySold = (int) $smartQtySoldTargets[$i];

            $hargaSatuan = (float) $product->harga;
            $subtotal = $hargaSatuan * $qtySold;

            $customer = $customers[$i % $customersCount];

            $transaction = Transaction::updateOrCreate(
                ['kode_transaksi' => $kodeTransaksi],
                [
                    'user_id' => $customer->id,
                    'tanggal_transaksi' => $transactionDate,
                    'total_harga' => $subtotal,
                    'ongkir' => 0,
                    'total_bayar' => $subtotal,
                    'metode_pembayaran' => 'cash',
                    'tipe_pengiriman' => 'pickup',
                    'status_pembayaran' => 'paid',
                    'status_pengiriman' => 'selesai',
                    'alamat_pengiriman' => 'Ambil di Toko',
                    'resi_pengiriman' => null,
                ]
            );

            DB::table('transactions')
                ->where('id', $transaction->id)
                ->update([
                    'created_at' => $transactionDate,
                    'updated_at' => $transactionDate,
                ]);

            $existingDetail = TransactionDetail::query()
                ->where('transaction_id', $transaction->id)
                ->where('product_id', $product->id)
                ->first();

            if ($existingDetail) {
                DB::table('transaction_details')
                    ->where('id', $existingDetail->id)
                    ->update([
                        'qty' => $qtySold,
                        'harga_satuan' => $hargaSatuan,
                        'subtotal' => $subtotal,
                        'created_at' => $transactionDate,
                        'updated_at' => $transactionDate,
                    ]);
            } else {
                $detail = TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $qtySold,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ]);

                DB::table('transaction_details')
                    ->where('id', $detail->id)
                    ->update([
                        'created_at' => $transactionDate,
                        'updated_at' => $transactionDate,
                    ]);
            }

            $desired = (int) $smartDesiredStocks[$i];
            if (! Schema::hasTable('product_batches')) {
                Product::whereKey($product->id)->update([
                    'stok' => DB::raw('LEAST(stok, '.$desired.')'),
                ]);
            }
        }
    }
}
