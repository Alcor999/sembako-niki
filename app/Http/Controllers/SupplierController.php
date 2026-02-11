<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::with('products')->paginate(15);

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        $products = Product::all();

        return view('admin.suppliers.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:100',
            'bank_account' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $supplier = Supplier::create($validated);

        return redirect()->route('admin.suppliers.show', $supplier)
            ->with('success', 'Supplier berhasil ditambahkan');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('products', 'purchases');
        $allProducts = Product::all();

        return view('admin.suppliers.show', compact('supplier', 'allProducts'));
    }

    public function edit(Supplier $supplier)
    {
        $products = Product::all();
        $supplier->load('products');

        return view('admin.suppliers.edit', compact('supplier', 'products'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'kota' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:100',
            'bank_account' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('admin.suppliers.show', $supplier)
            ->with('success', 'Supplier berhasil diupdate');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Supplier berhasil dihapus');
    }

    public function addProduct(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'hpp' => 'required|numeric|min:0',
            'min_order' => 'required|integer|min:1',
            'delivery_days' => 'required|integer|min:1',
        ]);

        $supplier->products()->syncWithoutDetaching([
            $validated['product_id'] => [
                'hpp' => $validated['hpp'],
                'min_order' => $validated['min_order'],
                'delivery_days' => $validated['delivery_days'],
            ],
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan ke supplier');
    }

    public function removeProduct(Supplier $supplier, Product $product)
    {
        $supplier->products()->detach($product->id);

        return back()->with('success', 'Produk berhasil dihapus dari supplier');
    }

    public function updateProductHpp(Request $request, Supplier $supplier, Product $product)
    {
        $validated = $request->validate([
            'hpp' => 'required|numeric|min:0',
        ]);

        $supplier->products()->updateExistingPivot($product->id, [
            'hpp' => $validated['hpp'],
        ]);

        return response()->json(['success' => true, 'message' => 'HPP berhasil diupdate']);
    }
}
