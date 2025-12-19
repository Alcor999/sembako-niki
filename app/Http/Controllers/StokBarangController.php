<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use App\Models\Product;
use Illuminate\Http\Request;

class StokBarangController extends Controller
{
    //

    public function index()
    {
        $stokBarangs = StokBarang::with('product')->orderBy('tanggal', 'desc')->paginate(20);
        return view('stok-barang.index', compact('stokBarangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $product = Product::find($request->product_id);

        StokBarang::create([
            'product_id' => $request->product_id,
            'tipe' => $request->tipe,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'tanggal' => now(),
        ]);

        // Update stok produk
        if ($request->tipe === 'masuk') {
            $product->increment('stok', $request->jumlah);
        } else {
            $product->decrement('stok', $request->jumlah);
        }

        return redirect()->back()->with('success', 'Stok berhasil diperbarui');
    }

    public function create()
    {
        $products = Product::orderBy('nama_produk')->get();
        return view('stok-barang.create', compact('products'));
    }
}
