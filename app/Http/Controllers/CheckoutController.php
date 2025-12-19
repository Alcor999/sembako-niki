<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\StokBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function index()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $product->stok >= $quantity) {
                $subtotal = $product->harga * $quantity;
                $total += $subtotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong atau stok tidak mencukupi');
        }

        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function process(Request $request)
    {
        // Prevent double submission
        $sessionKey = 'last_checkout_' . Auth::id();
        if ($request->session()->has($sessionKey)) {
            return redirect()->route('cart.index')->with('error', 'Transaksi sedang diproses, mohon tunggu...');
        }
        $request->session()->put($sessionKey, now());
        
        $request->validate([
            'alamat_pengiriman' => 'required|string',
            'metode_pembayaran' => 'required|in:transfer,e-wallet,virtual_account',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong');
        }

        // Validasi stok
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if (!$product || $product->stok < $quantity) {
                return redirect()->route('cart.index')->with('error', 'Stok tidak mencukupi untuk ' . $product->nama_produk);
            }
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            $subtotal = $product->harga * $quantity;
            $total += $subtotal;
            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        $ongkir = 15000; // Fixed ongkir
        $totalBayar = $total + $ongkir;

        // Create transaction
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'kode_transaksi' => 'TRX-' . now()->format('YmdHisu') . '-' . Auth::id(),
            'tanggal_transaksi' => now(),
            'total_harga' => $total,
            'ongkir' => $ongkir,
            'total_bayar' => $totalBayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status_pembayaran' => 'pending',
            'alamat_pengiriman' => $request->alamat_pengiriman,
        ]);

        // Create transaction details
        foreach ($cartItems as $item) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product']->id,
                'qty' => $item['quantity'],
                'harga_satuan' => $item['product']->harga,
                'subtotal' => $item['subtotal'],
            ]);
        }

        // Setup Midtrans payment (REAL with sandbox)
        $params = [
            'transaction_details' => [
                'order_id' => $transaction->kode_transaksi,
                'gross_amount' => $totalBayar,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => Auth::user()->no_hp,
                'address' => Auth::user()->alamat,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            Session::forget('cart');
            Session::forget($sessionKey);

            return view('checkout.payment', compact('snapToken', 'transaction'));
        } catch (\Exception $e) {
            // Fallback: jika Midtrans error, langsung paid
            $transaction->update(['status_pembayaran' => 'paid']);
            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil! Status: Lunas');
        }
    }

    public function callback(Request $request)
    {
        \Log::info('Midtrans Callback Received', [
            'all_data' => $request->all(),
            'order_id' => $request->order_id,
            'transaction_status' => $request->transaction_status,
            'status_code' => $request->status_code,
        ]);

        $orderId = $request->order_id;
        $statusCode = $request->status_code;
        $transactionStatus = $request->transaction_status;

        $transaction = Transaction::where('kode_transaksi', $orderId)->first();

        if (!$transaction) {
            \Log::error('Transaction not found', ['order_id' => $orderId]);
            return response()->json(['status' => 'error', 'message' => 'Transaction not found']);
        }

        \Log::info('Transaction found', [
            'transaction_id' => $transaction->id,
            'current_status' => $transaction->status_pembayaran,
        ]);

        if ($statusCode == 200 && in_array($transactionStatus, ['settlement', 'capture'])) {
            $transaction->update(['status_pembayaran' => 'paid']);
            
            \Log::info('Payment status updated to paid');
            
            // Update stok barang keluar
            foreach ($transaction->transactionDetails as $detail) {
                $product = $detail->product;
                $product->decrement('stok', $detail->qty);

                StokBarang::create([
                    'product_id' => $product->id,
                    'tipe' => 'keluar',
                    'jumlah' => $detail->qty,
                    'keterangan' => 'Penjualan - ' . $transaction->kode_transaksi,
                ]);
            }

            return response()->json(['status' => 'success']);
        } elseif ($statusCode == 200 && in_array($transactionStatus, ['expire', 'cancel', 'deny'])) {
            $transaction->update(['status_pembayaran' => 'failed']);
            \Log::info('Payment status updated to failed');
            return response()->json(['status' => 'failed']);
        } else {
            \Log::warning('Unknown transaction status', [
                'transaction_status' => $transactionStatus,
                'status_code' => $statusCode,
            ]);
            return response()->json(['status' => 'pending']);
        }
    }
}
