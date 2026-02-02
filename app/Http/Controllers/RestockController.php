<?php

namespace App\Http\Controllers;

use App\Services\ForecastService;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RestockController extends Controller
{
    protected ForecastService $forecastService;

    public function __construct(ForecastService $forecastService)
    {
        $this->forecastService = $forecastService;
    }

    /**
     * Display smart restock recommendations dashboard
     */
    public function index()
    {
        $recommendations = $this->forecastService->getRestockRecommendations();
        $summary = $this->forecastService->getRestockSummary();

        // Group by urgency status
        $critical = $recommendations->filter(fn($r) => $r['urgency_score'] >= 9);
        $high = $recommendations->filter(fn($r) => $r['urgency_score'] >= 7 && $r['urgency_score'] < 9);
        $medium = $recommendations->filter(fn($r) => $r['urgency_score'] >= 5 && $r['urgency_score'] < 7);
        $low = $recommendations->filter(fn($r) => $r['urgency_score'] < 5 && $r['urgency_score'] > 0);

        return view('admin.smart-restock', compact(
            'recommendations',
            'summary',
            'critical',
            'high',
            'medium',
            'low'
        ));
    }

    /**
     * Generate Purchase Order from recommendations
     */
    public function generatePO(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.supplier_id' => 'required|exists:suppliers,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.hpp' => 'required|numeric|min:0',
        ]);

        // Group items by supplier
        $itemsBySupplier = collect($validated['items'])->groupBy('supplier_id');

        $createdPOs = [];

        foreach ($itemsBySupplier as $supplierId => $items) {
            // Create PO for this supplier
            $po = Purchase::create([
                'supplier_id' => $supplierId,
                'no_po' => 'PO-' . date('Ymd') . '-' . str_pad(Purchase::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT),
                'tanggal_po' => Carbon::now(),
                'status' => 'draft',
                'total' => 0,
                'catatan' => 'Generated from Smart Restock Recommendations',
            ]);

            $total = 0;
            foreach ($items as $item) {
                $subtotal = $item['qty'] * $item['hpp'];
                PurchaseItem::create([
                    'purchase_id' => $po->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'hpp' => $item['hpp'],
                    'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }

            $po->update(['total' => $total]);
            $createdPOs[] = $po;
        }

        $message = count($createdPOs) === 1
            ? 'Purchase Order berhasil dibuat!'
            : count($createdPOs) . ' Purchase Orders berhasil dibuat!';

        return redirect()->route('admin.purchases.index')
            ->with('success', $message);
    }

    /**
     * Quick restock single product
     */
    public function quickRestock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'qty' => 'required|integer|min:1',
            'hpp' => 'required|numeric|min:0',
        ]);

        $po = Purchase::create([
            'supplier_id' => $validated['supplier_id'],
            'no_po' => 'PO-' . date('Ymd') . '-' . str_pad(Purchase::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT),
            'tanggal_po' => Carbon::now(),
            'status' => 'draft',
            'total' => $validated['qty'] * $validated['hpp'],
            'catatan' => 'Quick restock for ' . $product->nama_produk,
        ]);

        PurchaseItem::create([
            'purchase_id' => $po->id,
            'product_id' => $product->id,
            'qty' => $validated['qty'],
            'hpp' => $validated['hpp'],
            'subtotal' => $validated['qty'] * $validated['hpp'],
        ]);

        return redirect()->route('admin.purchases.show', $po)
            ->with('success', 'Purchase Order untuk ' . $product->nama_produk . ' berhasil dibuat!');
    }
}
