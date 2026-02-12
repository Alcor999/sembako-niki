<?php

namespace App\Services;

use App\Models\Product;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ForecastService
{
    /**
     * Safety stock buffer in days
     */
    protected int $safetyStockDays = 3;

    /**
     * Target supply days for ordering
     */
    protected int $targetSupplyDays = 30;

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
            $sold = (int) ($sales[$product->id] ?? 0);
            $avgDaily = $lookbackDays > 0 ? $sold / $lookbackDays : 0.0;
            $currentStock = $product->availableStock();
            $daysToOut = $avgDaily > 0 ? round($currentStock / $avgDaily, 1) : null; // null = tidak terjual

            $results[] = [
                'product' => $product,
                'current_stock' => $currentStock,
                'avg_daily_sold' => round($avgDaily, 2),
                'days_to_stockout' => $daysToOut,
            ];
        }

        // Urutkan: yang paling cepat habis dulu
        usort($results, function ($a, $b) {
            // null di akhir
            if ($a['days_to_stockout'] === null) {
                return 1;
            }
            if ($b['days_to_stockout'] === null) {
                return -1;
            }

            return $a['days_to_stockout'] <=> $b['days_to_stockout'];
        });

        return $results;
    }

    /**
     * Get comprehensive restock recommendations with supplier info
     */
    public function getRestockRecommendations(int $lookbackDays = 14): Collection
    {
        $startDate = Carbon::now()->subDays($lookbackDays)->startOfDay();

        // Get sales data per product
        $salesData = TransactionDetail::query()
            ->selectRaw('product_id, SUM(qty) as total_qty, COUNT(DISTINCT transaction_id) as transaction_count')
            ->where('created_at', '>=', $startDate)
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $recommendations = collect();

        foreach (Product::with('suppliers')->get() as $product) {
            $sales = $salesData[$product->id] ?? null;
            $totalSold = $sales ? (int) $sales->total_qty : 0;
            $avgDailySales = $lookbackDays > 0 ? $totalSold / $lookbackDays : 0;

            $currentStock = $product->availableStock();

            // Days to stockout
            $daysToStockout = $avgDailySales > 0 ? $currentStock / $avgDailySales : null;

            // Get best supplier (lowest HPP with reasonable delivery time)
            $bestSupplier = $this->getBestSupplier($product);
            $leadTime = $bestSupplier ? $bestSupplier->pivot->delivery_days : 7;

            // Calculate reorder point
            $safetyStock = ceil($avgDailySales * $this->safetyStockDays);
            $reorderPoint = ceil(($leadTime * $avgDailySales) + $safetyStock);

            // Calculate suggested order quantity
            $suggestedQty = $this->calculateOrderQuantity($currentStock, $avgDailySales, $safetyStock);

            // Calculate urgency score (1-10)
            $urgencyScore = $this->calculateUrgencyScore($daysToStockout, $currentStock, $reorderPoint);

            // Determine status
            $status = $this->determineStatus($urgencyScore);

            // Estimated cost
            $estimatedCost = $bestSupplier ? $suggestedQty * $bestSupplier->pivot->hpp : 0;

            $recommendations->push([
                'product' => $product,
                'current_stock' => $currentStock,
                'avg_daily_sales' => round($avgDailySales, 2),
                'days_to_stockout' => $daysToStockout !== null ? round($daysToStockout, 1) : null,
                'reorder_point' => $reorderPoint,
                'suggested_qty' => max(0, $suggestedQty),
                'urgency_score' => $urgencyScore,
                'status' => $status,
                'best_supplier' => $bestSupplier,
                'lead_time' => $leadTime,
                'estimated_cost' => $estimatedCost,
                'needs_restock' => $currentStock <= $reorderPoint,
            ]);
        }

        // Sort by urgency score descending
        return $recommendations->sortByDesc('urgency_score')->values();
    }

    /**
     * Get items that need immediate restock
     */
    public function getUrgentRestockItems(): Collection
    {
        return $this->getRestockRecommendations()
            ->filter(fn ($item) => $item['needs_restock'] && $item['urgency_score'] >= 5);
    }

    /**
     * Get summary statistics for restock dashboard
     */
    public function getRestockSummary(): array
    {
        $recommendations = $this->getRestockRecommendations();

        $needsRestock = $recommendations->filter(fn ($r) => ($r['suggested_qty'] ?? 0) > 0 && $r['best_supplier']);
        $critical = $recommendations->filter(fn ($r) => $r['urgency_score'] >= 9);
        $warning = $recommendations->filter(fn ($r) => $r['urgency_score'] >= 5 && $r['urgency_score'] < 9);

        return [
            'total_products' => $recommendations->count(),
            'needs_restock_count' => $needsRestock->count(),
            'critical_count' => $critical->count(),
            'warning_count' => $warning->count(),
            'estimated_total_cost' => $needsRestock->sum('estimated_cost'),
            'avg_days_to_stockout' => $recommendations
                ->filter(fn ($r) => $r['days_to_stockout'] !== null)
                ->avg('days_to_stockout'),
        ];
    }

    /**
     * Get best supplier for a product (lowest HPP with delivery consideration)
     */
    protected function getBestSupplier(Product $product)
    {
        if ($product->suppliers->isEmpty()) {
            return null;
        }

        // Score = HPP / (1 + delivery_days * 0.01) - lower is better
        // This prioritizes low price but slightly penalizes slower delivery
        return $product->suppliers->sortBy(function ($supplier) {
            $hpp = $supplier->pivot->hpp;
            $deliveryDays = $supplier->pivot->delivery_days ?? 7;

            return $hpp / (1 + $deliveryDays * 0.01);
        })->first();
    }

    /**
     * Calculate optimal order quantity
     */
    protected function calculateOrderQuantity(int $currentStock, float $avgDailySales, int $safetyStock): int
    {
        if ($avgDailySales <= 0) {
            return 0;
        }

        $targetStock = ceil($this->targetSupplyDays * $avgDailySales) + $safetyStock;
        $orderQty = $targetStock - $currentStock;

        return max(0, (int) ceil($orderQty));
    }

    /**
     * Calculate urgency score (0-10)
     */
    protected function calculateUrgencyScore(?float $daysToStockout, int $currentStock, int $reorderPoint): int
    {
        // No sales = no urgency
        if ($daysToStockout === null) {
            return 0;
        }

        // Critical: will stockout in 3 days or less
        if ($daysToStockout <= 3) {
            return 10;
        }

        // Very High: 4-5 days
        if ($daysToStockout <= 5) {
            return 9;
        }

        // High: 6-7 days
        if ($daysToStockout <= 7) {
            return 8;
        }

        // Medium-High: 8-10 days
        if ($daysToStockout <= 10) {
            return 7;
        }

        // Medium: 11-14 days
        if ($daysToStockout <= 14) {
            return 6;
        }

        // Below reorder point
        if ($currentStock <= $reorderPoint) {
            return 5;
        }

        // Low: 15-21 days
        if ($daysToStockout <= 21) {
            return 4;
        }

        // Very low: 22-30 days
        if ($daysToStockout <= 30) {
            return 3;
        }

        // Minimal: 31-60 days
        if ($daysToStockout <= 60) {
            return 2;
        }

        // No urgency: more than 60 days supply
        return 1;
    }

    /**
     * Determine status label based on urgency score
     */
    protected function determineStatus(int $urgencyScore): array
    {
        return match (true) {
            $urgencyScore >= 9 => ['label' => 'CRITICAL', 'color' => 'red', 'bg' => 'bg-red-100', 'text' => 'text-red-800'],
            $urgencyScore >= 7 => ['label' => 'HIGH', 'color' => 'orange', 'bg' => 'bg-orange-100', 'text' => 'text-orange-800'],
            $urgencyScore >= 5 => ['label' => 'MEDIUM', 'color' => 'yellow', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-800'],
            $urgencyScore >= 3 => ['label' => 'LOW', 'color' => 'blue', 'bg' => 'bg-blue-100', 'text' => 'text-blue-800'],
            default => ['label' => 'OK', 'color' => 'green', 'bg' => 'bg-green-100', 'text' => 'text-green-800'],
        };
    }
}
