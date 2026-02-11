<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductReviewSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->orderBy('id')->first();

        $transactions = Transaction::query()
            ->where('status_pembayaran', 'paid')
            ->with('transactionDetails')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        if ($transactions->isEmpty()) {
            return;
        }

        $created = 0;

        foreach ($transactions as $index => $transaction) {
            $detail = $transaction->transactionDetails->first();
            if (! $detail) {
                continue;
            }

            $productExists = Product::whereKey($detail->product_id)->exists();
            $userExists = User::whereKey($transaction->user_id)->exists();

            if (! $productExists || ! $userExists) {
                continue;
            }

            $rating = match (true) {
                $index % 5 === 0 => 5,
                $index % 4 === 0 => 4,
                $index % 3 === 0 => 3,
                default => 4,
            };

            $comment = match ($rating) {
                5 => 'Barang sesuai, pengiriman cepat, recommended.',
                4 => 'Produk bagus dan sesuai deskripsi.',
                3 => 'Lumayan, semoga stok selalu tersedia.',
                default => 'Oke.',
            };

            $review = ProductReview::firstOrCreate(
                [
                    'product_id' => $detail->product_id,
                    'user_id' => $transaction->user_id,
                ],
                [
                    'rating' => $rating,
                    'comment' => $comment,
                ]
            );

            if (
                $admin
                && $review->admin_reply === null
                && $index % 3 === 0
            ) {
                $review->update([
                    'admin_reply' => 'Terima kasih review-nya! Kami akan terus tingkatkan layanan.',
                ]);
            }

            $created++;
            if ($created >= 25) {
                break;
            }
        }
    }
}
