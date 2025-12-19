@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Summary -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Detail Pesanan</h2>
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                    <div class="flex justify-between items-center border-b pb-4">
                        <div>
                            <h3 class="font-medium text-gray-900">{{ $item['product']->nama_produk }}</h3>
                            <p class="text-sm text-gray-600">{{ $item['quantity'] }} x Rp {{ number_format($item['product']->harga, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-medium text-gray-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Alamat Pengiriman</h2>
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf
                        <textarea name="alamat_pengiriman" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500" placeholder="Masukkan alamat pengiriman lengkap">{{ Auth::user()->alamat }}</textarea>
                        
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                            <select name="metode_pembayaran" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500">
                                <option value="transfer">Transfer Bank</option>
                                <option value="e-wallet">E-Wallet</option>
                                <option value="virtual_account">Virtual Account</option>
                            </select>
                        </div>

                        <button type="submit" onclick="this.disabled=true; this.innerHTML='Memproses...'; this.form.submit();" class="mt-6 w-full bg-green-600 text-white py-3 rounded-md hover:bg-green-700">
                            Proses Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Order Total -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Ringkasan</h2>
                <div class="space-y-2">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkir</span>
                        <span>Rp {{ number_format(15000, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t pt-2 mt-4">
                        <div class="flex justify-between font-bold text-xl">
                            <span>Total</span>
                            <span class="text-green-600">Rp {{ number_format($total + 15000, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

