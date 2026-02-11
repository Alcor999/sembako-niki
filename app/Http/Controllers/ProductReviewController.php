<?php

namespace App\Http\Controllers;

use App\Models\ProductReview;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductReviewController extends Controller
{
    public function store(Request $request, Transaction $transaction)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        // Pastikan user sudah transaksi produk tersebut
        $hasTransaction = $transaction->transactionDetails()
            ->where('product_id', $request->product_id)
            ->exists();

        if (! $hasTransaction && Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Anda tidak dapat memberikan review untuk produk ini');
        }

        ProductReview::create([
            'product_id' => $request->product_id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Review berhasil ditambahkan');
    }

    public function reply(Request $request, ProductReview $review)
    {
        $request->validate([
            'admin_reply' => 'required|string',
        ]);

        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $review->update([
            'admin_reply' => $request->admin_reply,
        ]);

        return redirect()->back()->with('success', 'Balasan berhasil ditambahkan');
    }
}
