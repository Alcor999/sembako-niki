<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokBarang;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class KasirController extends Controller
{
    public function dashboard()
    {
        $today_transactions = Transaction::whereDate('created_at', today())->count();
        $today_revenue = Transaction::where('status_pembayaran', 'paid')
            ->whereDate('created_at', today())
            ->sum('total_bayar');

        $recent_transactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get pending cash orders
        $pending_cash_orders = Transaction::with(['user', 'transactionDetails.product'])
            ->where('metode_pembayaran', 'cash')
            ->where('status_pembayaran', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('kasir.dashboard', compact('today_transactions', 'today_revenue', 'recent_transactions', 'pending_cash_orders'));
    }

    public function offlineTransaction()
    {
        $products = Product::where('stok', '>', 0)->orderBy('nama_produk')->get();

        return view('kasir.offline-transaction', compact('products'));
    }

    public function storeOfflineTransaction(Request $request)
    {
        // Prevent double submission
        $sessionKey = 'last_offline_transaction_'.Auth::id();
        if ($request->session()->has($sessionKey)) {
            $request->session()->forget($sessionKey); // Clear stale session
        }
        $request->session()->put($sessionKey, now());

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        // Log untuk debug
        \Log::info('Items received:', ['items' => $request->items]);

        $total = 0;
        $items = [];

        // Validasi stok dan hitung total
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            if (! $product || $product->availableStock() < $item['qty']) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk '.$product->nama_produk);
            }

            $subtotal = $product->harga * $item['qty'];
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'qty' => $item['qty'],
                'subtotal' => $subtotal,
            ];
        }

        // Buat transaksi offline
        $transaction = Transaction::create([
            'user_id' => Auth::id(), // Kasir
            'kode_transaksi' => 'POS-'.now()->format('YmdHisu').'-'.Auth::id(),
            'tanggal_transaksi' => now(),
            'total_harga' => $total,
            'ongkir' => 0,
            'total_bayar' => $total,
            'metode_pembayaran' => 'cash',
            'tipe_pengiriman' => 'pickup',
            'status_pembayaran' => 'paid',
            'status_pengiriman' => 'selesai',
            'alamat_pengiriman' => 'Transaksi Offline di Toko',
        ]);

        // Buat detail transaksi
        foreach ($items as $item) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product']->id,
                'qty' => $item['qty'],
                'harga_satuan' => $item['product']->harga,
                'subtotal' => $item['subtotal'],
            ]);

            // Kurangi stok
            try {
                $item['product']->consumeStock($item['qty']);
            } catch (\Throwable $t) {
                $transaction->update(['status_pembayaran' => 'failed']);

                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk menyelesaikan transaksi');
            }

            // Catat stok keluar
            StokBarang::create([
                'product_id' => $item['product']->id,
                'tipe' => 'keluar',
                'jumlah' => $item['qty'],
                'keterangan' => 'Transaksi Offline - '.$transaction->kode_transaksi,
            ]);
        }

        Session::forget($sessionKey); // Clear session

        // Load transaction details dengan relasi
        $transaction->load('transactionDetails.product');

        return view('kasir.receipt', compact('transaction'));
    }

    public function transactions()
    {
        $transactions = Transaction::with('user')->orderBy('created_at', 'desc')->paginate(20);

        return view('kasir.transactions', compact('transactions'));
    }

    /**
     * Display pending cash orders waiting for payment confirmation
     */
    public function cashOrders()
    {
        $pending_orders = Transaction::with(['user', 'transactionDetails.product'])
            ->where('metode_pembayaran', 'cash')
            ->where('status_pembayaran', 'pending')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('kasir.cash-orders', compact('pending_orders'));
    }

    /**
     * Confirm cash payment from customer
     */
    public function confirmCashPayment(Transaction $transaction)
    {
        // Verify it's a pending cash order
        if ($transaction->metode_pembayaran !== 'cash' || $transaction->status_pembayaran !== 'pending') {
            return redirect()->back()->with('error', 'Transaksi ini tidak valid untuk konfirmasi pembayaran cash.');
        }

        // Update status to paid
        $transaction->update([
            'status_pembayaran' => 'paid',
            'tipe_pengiriman' => 'pickup',
            'ongkir' => 0,
            'alamat_pengiriman' => 'Ambil di Toko',
            'status_pengiriman' => 'selesai',
        ]);

        // Update stock
        $transaction->loadMissing('transactionDetails.product');
        foreach ($transaction->transactionDetails as $detail) {
            $product = $detail->product;
            try {
                $product->consumeStock($detail->qty);
            } catch (\Throwable $t) {
                $transaction->update(['status_pembayaran' => 'failed']);

                return redirect()->back()->with('error', 'Stok tidak mencukupi untuk menyelesaikan transaksi');
            }

            StokBarang::create([
                'product_id' => $product->id,
                'tipe' => 'keluar',
                'jumlah' => $detail->qty,
                'keterangan' => 'Penjualan Cash - '.$transaction->kode_transaksi,
            ]);
        }

        return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi untuk transaksi '.$transaction->kode_transaksi);
    }
}
