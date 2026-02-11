<?php

namespace Database\Seeders;

use App\Models\ProductBatch;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('product_batches')) {
            return;
        }

        $suppliers = Supplier::all();

        foreach ($suppliers as $supplier) {
            for ($i = 1; $i <= 3; $i++) {
                $status = match ($i) {
                    1 => 'draft',
                    2 => 'ordered',
                    default => 'received',
                };

                $noPo = sprintf('PO-DEMO-%d-%02d', $supplier->id, $i);

                $po = Purchase::updateOrCreate(
                    ['no_po' => $noPo],
                    [
                        'supplier_id' => $supplier->id,
                        'tanggal_po' => now()->subDays($i + 3),
                        'tanggal_terima' => $status === 'received' ? now()->subDays(1) : null,
                        'status' => $status,
                        'keterangan' => "Pembelian barang rutin dari {$supplier->nama_supplier}",
                        'total' => 0,
                    ]
                );

                $po->items()->delete();

                $supplierProducts = $supplier->products()->take(3)->get();
                if ($supplierProducts->count() === 0) {
                    continue;
                }

                $total = 0;
                foreach ($supplierProducts as $sp) {
                    $qty = 10 + ($i * 2);
                    $hpp = (float) $sp->pivot->hpp;
                    $subtotal = $qty * $hpp;
                    $total += $subtotal;

                    $item = PurchaseItem::create([
                        'purchase_id' => $po->id,
                        'product_id' => $sp->id,
                        'qty' => $qty,
                        'hpp' => $hpp,
                        'subtotal' => $subtotal,
                    ]);

                    if ($status === 'received') {
                        $expiredAt = match (true) {
                            $item->id % 3 === 0 => Carbon::now()->subDays(2)->toDateString(),
                            $item->id % 3 === 1 => Carbon::now()->addDays(10)->toDateString(),
                            default => Carbon::now()->addDays(90)->toDateString(),
                        };

                        ProductBatch::updateOrCreate(
                            [
                                'purchase_item_id' => $item->id,
                            ],
                            [
                                'product_id' => $item->product_id,
                                'supplier_id' => $supplier->id,
                                'purchase_id' => $po->id,
                                'batch_code' => 'PO-'.$po->no_po.'-ITEM-'.$item->id,
                                'expired_at' => $expiredAt,
                                'received_at' => $po->tanggal_terima ?? Carbon::now(),
                                'qty_received' => (int) $item->qty,
                                'qty_remaining' => (int) $item->qty,
                            ]
                        );
                    }
                }

                $po->update(['total' => $total]);
            }
        }
    }
}
