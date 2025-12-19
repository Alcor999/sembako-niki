<?php

namespace App\Services;

use App\Models\Product;
use App\Models\TransactionDetail;
use Carbon\Carbon;

class ForecastService
{
    /**
     * Hitung rata-rata penjualan harian 7 hari terakhir per produk,
     * lalu estimasi hari hingga stok habis.
     */
    public function forecastDaysToStockout(int $lookbackDays = 7): array
    {
        $startDate = Carbon::now()->subDays($lookbackDays)->startOfDay();

        // Ambil penjualan per produk dalam 7 hari
        $sales = TransactionDetail::query()
            ->selectRaw('product_id, SUM(qty) as total_qty')
            ->where('created_at', '>=', $startDate)
            ->groupBy('product_id')
            ->pluck('total_qty', 'product_id');

        $results = [];

        /** @var Product $product */
        foreach (Product::all() as $product) {
            $sold = (int)($sales[$product->id] ?? 0);
            $avgDaily = $lookbackDays > 0 ? $sold / $lookbackDays : 0.0;
            $daysToOut = $avgDaily > 0 ? round($product->stok / $avgDaily, 1) : null; // null = tidak terjual

            $results[] = [
                'product' => $product,
                'avg_daily_sold' => round($avgDaily, 2),
                'days_to_stockout' => $daysToOut,
            ];
        }

        // Urutkan: yang paling cepat habis dulu
        usort($results, function ($a, $b) {
            // null di akhir
            if ($a['days_to_stockout'] === null) return 1;
            if ($b['days_to_stockout'] === null) return -1;
            return $a['days_to_stockout'] <=> $b['days_to_stockout'];
        });

        return $results;
    }
}


