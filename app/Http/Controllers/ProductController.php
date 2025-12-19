<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // Filter kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12);
        $categories = Product::select('kategori')->distinct()->pluck('kategori');

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('reviews.user');
        return view('products.show', compact('product'));
    }
}
