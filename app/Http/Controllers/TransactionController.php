<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        // Pastikan transaksi milik user yang login
        if ($transaction->user_id !== Auth::id() && Auth::user()->role !== 'admin' && Auth::user()->role !== 'kasir') {
            abort(403);
        }

        $transaction->load(['transactionDetails.product', 'user']);

        // Jika admin, gunakan view khusus admin
        if (Auth::user()->role === 'admin') {
            return view('admin.transaction-show', compact('transaction'));
        }

        return view('transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        if ($transaction->tipe_pengiriman === 'pickup') {
            return redirect()->back()->with('error', 'Pesanan pickup tidak memiliki status pengiriman');
        }

        $request->validate([
            'status_pengiriman' => 'required|in:menunggu,dikemas,dikirim,selesai',
            'resi_pengiriman' => 'nullable|string|max:100',
        ]);

        $transaction->update([
            'status_pengiriman' => $request->status_pengiriman,
            'resi_pengiriman' => $request->resi_pengiriman ?? $transaction->resi_pengiriman,
        ]);

        return redirect()->back()->with('success', 'Status pesanan diperbarui');
    }

    public function markAsPaid(Transaction $transaction)
    {
        // Update status pembayaran jadi paid
        $transaction->update(['status_pembayaran' => 'paid']);

        // Update stok barang keluar
        $transaction->loadMissing('transactionDetails.product');
        foreach ($transaction->transactionDetails as $detail) {
            $product = $detail->product;
            try {
                $product->consumeStock($detail->qty);
            } catch (\Throwable $t) {
                $transaction->update(['status_pembayaran' => 'failed']);

                return response()->json(['success' => false, 'message' => 'Insufficient stock'], 409);
            }

            \App\Models\StokBarang::create([
                'product_id' => $product->id,
                'tipe' => 'keluar',
                'jumlah' => $detail->qty,
                'keterangan' => 'Penjualan - '.$transaction->kode_transaksi,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
