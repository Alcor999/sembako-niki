@extends('layouts.app')

@section('title', $product->nama_produk)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="lg:flex">
            <!-- Product Image -->
            <div class="lg:w-1/2">
                @if($product->gambar_url)
                    <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}" class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center">
                        <svg class="h-48 w-48 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="lg:w-1/2 p-8">
                @php($availableStock = $product->availableStock())
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->nama_produk }}</h1>
                <p class="text-green-600 text-3xl font-bold mb-4">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                
                <div class="mb-6">
                    <p class="text-gray-600 mb-2">
                        <strong>Kategori:</strong> {{ $product->kategori }}
                    </p>
                    <p class="text-gray-600 mb-2">
                        <strong>Stok tersedia:</strong> {{ $availableStock }} {{ $product->satuan }}
                    </p>
                    @if($product->deskripsi)
                        <div class="mt-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h3>
                            <p class="text-gray-600">{{ $product->deskripsi }}</p>
                        </div>
                    @endif
                </div>

                @if($availableStock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ $availableStock }}" class="w-24 px-3 py-2 border border-gray-300 rounded-md text-center">
                        <button type="submit" class="flex-1 bg-green-600 text-white py-3 px-6 rounded-md hover:bg-green-700">
                            Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <button disabled class="w-full bg-gray-300 text-gray-600 py-3 px-6 rounded-md cursor-not-allowed">
                        Stok Habis
                    </button>
                @endif

                <a href="{{ route('home') }}" class="block mt-4 text-center text-green-600 hover:text-green-700">
                    ← Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>

    <!-- Reviews -->
    @if($product->reviews->count() > 0)
    <div class="mt-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Ulasan Pelanggan</h2>
        <div class="space-y-4">
            @foreach($product->reviews as $review)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center">
                        <span class="font-semibold text-gray-900">{{ $review->user->name }}</span>
                        <div class="ml-2 flex text-yellow-400">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating)
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                @endif
                            @endfor
                        </div>
                    </div>
                    <span class="text-sm text-gray-500">{{ $review->created_at->format('d M Y') }}</span>
                </div>
                @if($review->comment)
                    <p class="text-gray-700">{{ $review->comment }}</p>
                @endif
                @if($review->admin_reply)
                    <div class="mt-3 bg-green-50 border-l-4 border-green-400 p-3">
                        <p class="text-sm"><strong>Admin:</strong> {{ $review->admin_reply }}</p>
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
