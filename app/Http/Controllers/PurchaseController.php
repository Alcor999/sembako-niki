<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::with('products')->get();
        return view('admin.purchases.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal_po' => 'required|date',
            'keterangan' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.hpp' => 'required|numeric|min:0',
        ]);

        $validated['no_po'] = 'PO-' . now()->format('YmdHisu') . '-' . $validated['supplier_id'];
        $validated['tanggal_po'] = $validated['tanggal_po'] . ' ' . now()->format('H:i:s');

        $purchase = Purchase::create($validated);

        // Add items to purchase
        $total = 0;
        foreach ($request->items as $item) {
            $subtotal = $item['qty'] * $item['hpp'];
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
                'hpp' => $item['hpp'],
                'subtotal' => $subtotal,
            ]);
            $total += $subtotal;
        }

        $purchase->update(['total' => $total]);

        return redirect()->route('admin.purchases.show', $purchase)
            ->with('success', 'PO berhasil dibuat dengan ' . count($request->items) . ' item');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('supplier', 'items.product');
        $supplier_products = $purchase->supplier->products;
        return view('admin.purchases.show', compact('purchase', 'supplier_products'));
    }

    public function edit(Purchase $purchase)
    {
        $suppliers = Supplier::all();
        $purchase->load('supplier', 'items');
        return view('admin.purchases.edit', compact('purchase', 'suppliers'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        if ($purchase->status !== 'draft') {
            return back()->with('error', 'Hanya PO draft yang bisa diupdate');
        }

        $validated = $request->validate([
            'tanggal_po' => 'required|date',
            'tanggal_terima' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        if ($validated['tanggal_po']) {
            $validated['tanggal_po'] = $validated['tanggal_po'] . ' ' . now()->format('H:i:s');
        }

        $purchase->update($validated);

        return redirect()->route('admin.purchases.show', $purchase)
            ->with('success', 'PO berhasil diupdate');
    }

    public function destroy(Purchase $purchase)
    {
        if ($purchase->status !== 'draft') {
            return back()->with('error', 'Hanya PO draft yang bisa dihapus');
        }

        $purchase->delete();
        return redirect()->route('admin.purchases.index')
            ->with('success', 'PO berhasil dihapus');
    }

    // Add item to purchase
    public function addItem(Request $request, Purchase $purchase)
    {
        if ($purchase->status !== 'draft') {
            return back()->with('error', 'Hanya PO draft yang bisa ditambahi item');
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
            'hpp' => 'required|numeric|min:0',
        ]);

        $subtotal = $validated['qty'] * $validated['hpp'];

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product_id' => $validated['product_id'],
            'qty' => $validated['qty'],
            'hpp' => $validated['hpp'],
            'subtotal' => $subtotal,
        ]);

        // Update purchase total
        $total = $purchase->items()->sum('subtotal');
        $purchase->update(['total' => $total]);

        return back()->with('success', 'Item berhasil ditambahkan');
    }

    // Remove item from purchase
    public function removeItem(Purchase $purchase, PurchaseItem $item)
    {
        if ($purchase->status !== 'draft') {
            return back()->with('error', 'Hanya PO draft yang bisa diedit');
        }

        $item->delete();

        // Update purchase total
        $total = $purchase->items()->sum('subtotal');
        $purchase->update(['total' => $total]);

        return back()->with('success', 'Item berhasil dihapus');
    }

    // Update HPP item
    public function updateHpp(Request $request, PurchaseItem $item)
    {
        $validated = $request->validate([
            'hpp' => 'required|numeric|min:0',
        ]);

        $purchase = $item->purchase;

        // Check if purchase is in draft status
        if ($purchase->status !== 'draft') {
            return response()->json(['success' => false, 'message' => 'Hanya PO draft yang bisa diedit'], 400);
        }

        // Update item hpp and subtotal
        $subtotal = $validated['hpp'] * $item->qty;
        $item->update([
            'hpp' => $validated['hpp'],
            'subtotal' => $subtotal,
        ]);

        // Update purchase total
        $total = $purchase->items()->sum('subtotal');
        $purchase->update(['total' => $total]);

        return response()->json(['success' => true, 'message' => 'HPP berhasil diupdate']);
    }

    // Change PO status
    public function updateStatus(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,ordered,received,cancelled',
        ]);

        if ($validated['status'] === 'received' && !$request->has('tanggal_terima')) {
            return back()->with('error', 'Tanggal terima harus diisi');
        }

        if ($validated['status'] === 'received') {
            $purchase->update([
                'status' => 'received',
                'tanggal_terima' => now(),
            ]);

            // Auto update stok products
            foreach ($purchase->items as $item) {
                $item->product->increment('stok', $item->qty);
            }
        } else {
            $purchase->update(['status' => $validated['status']]);
        }

        return back()->with('success', 'Status PO berhasil diupdate');
    }
}

