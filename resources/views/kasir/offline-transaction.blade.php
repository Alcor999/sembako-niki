@extends('layouts.app')

@section('title', 'Transaksi Offline')

@section('scripts')
<script>
    let itemIndex = {{ count($products) ? 1 : 0 }};
    
    function addItem() {
        const container = document.getElementById('items-container');
        const newItem = document.createElement('div');
        newItem.className = 'flex gap-4 mb-4';
        newItem.innerHTML = `
            <select name="items[${itemIndex}][product_id]" required class="flex-1 border border-gray-300 rounded-md px-3 py-2">
                <option value="">Pilih Produk</option>
                @foreach($products as $product)
                <option value="{{ $product->id }}" data-price="{{ $product->harga }}">{{ $product->nama_produk }} - Rp {{ number_format($product->harga, 0, ',', '.') }}</option>
                @endforeach
            </select>
            <input type="number" name="items[${itemIndex}][qty]" min="1" placeholder="Qty" required class="w-24 border border-gray-300 rounded-md px-3 py-2">
            <button type="button" onclick="this.parentElement.remove()" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">Hapus</button>
        `;
        container.appendChild(newItem);
        itemIndex++;
    }
    
    function removeItem(button) {
        button.parentElement.remove();
    }
</script>
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Transaksi Offline</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('kasir.offline-transaction.store') }}" method="POST">
            @csrf
            
            <div id="items-container">
                <div class="flex gap-4 mb-4">
                    <select name="items[0][product_id]" required class="flex-1 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->harga }}">
                            {{ $product->nama_produk }} - Rp {{ number_format($product->harga, 0, ',', '.') }} (Stok: {{ $product->stok }})
                        </option>
                        @endforeach
                    </select>
                    <input type="number" name="items[0][qty]" min="1" placeholder="Jumlah" required class="w-24 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500">
                    <button type="button" onclick="this.parentElement.remove()" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">Hapus</button>
                </div>
            </div>

            <button type="button" onclick="addItem()" class="mb-4 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                + Tambah Item
            </button>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('kasir.dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" onclick="this.disabled=true; this.innerHTML='Memproses...'; this.form.submit();" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Proses Transaksi</button>
            </div>
        </form>
    </div>
</div>
@endsection

