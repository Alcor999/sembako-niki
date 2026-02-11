<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StokBarang;
use Carbon\Carbon;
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
            'expired_at' => 'nullable|date',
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
            $expiredAt = $request->expired_at ? Carbon::parse($request->expired_at) : null;
            $product->receiveManualStock($request->jumlah, $expiredAt);
        } else {
            try {
                $product->consumeStock($request->jumlah);
            } catch (\Throwable $t) {
                return redirect()->back()->with('error', 'Stok batch tidak mencukupi untuk '.$product->nama_produk);
            }
        }

        return redirect()->back()->with('success', 'Stok berhasil diperbarui');
    }

    public function create()
    {
        $products = Product::orderBy('nama_produk')->get();

        return view('stok-barang.create', compact('products'));
    }
}
