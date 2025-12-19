<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $product->stok > 0) {
                $subtotal = $product->harga * $quantity;
                $total += $subtotal;
                $cartItems[] = [
                    'id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                    'harga' => $product->harga,
                    'stok' => $product->stok,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                    'gambar' => $product->gambar_url,
                ];
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stok,
        ]);

        $cart = Session::get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id] += $request->quantity;
        } else {
            $cart[$product->id] = $request->quantity;
        }

        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stok,
        ]);

        $cart = Session::get('cart', []);
        $cart[$product->id] = $request->quantity;
        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Keranjang diperbarui');
    }

    public function remove(Product $product)
    {
        $cart = Session::get('cart', []);
        unset($cart[$product->id]);
        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang');
    }
}
