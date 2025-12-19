@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('scripts')
<script>
    // Real-time calculation
    function updateCart() {
        let grandTotal = 0;
        
        // Hitung subtotal untuk setiap item
        document.querySelectorAll('[data-item-row]').forEach(row => {
            const price = parseFloat(row.getAttribute('data-price'));
            const quantityInput = row.querySelector('input[name="quantity"]');
            const subtotalCell = row.querySelector('[data-subtotal]');
            
            if (quantityInput && subtotalCell) {
                const quantity = parseInt(quantityInput.value) || 0;
                const subtotal = price * quantity;
                
                // Update subtotal display
                subtotalCell.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                
                // Add to grand total
                grandTotal += subtotal;
            }
        });
        
        // Update grand total
        const totalCell = document.getElementById('grand-total');
        if (totalCell) {
            totalCell.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }
    }
    
    // Auto-submit form when quantity changes
    document.addEventListener('DOMContentLoaded', function() {
        updateCart(); // Initial calculation
        
        document.querySelectorAll('input[name="quantity"]').forEach(input => {
            input.addEventListener('change', function() {
                updateCart(); // Real-time calculation
                this.form.submit(); // Auto-submit to update session
            });
        });
    });
</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

    @if(count($cartItems) > 0)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($cartItems as $item)
                <tr data-item-row data-price="{{ $item['harga'] }}">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($item['gambar'])
                                <img class="h-16 w-16 object-cover rounded" src="{{ $item['gambar'] }}" alt="">
                            @endif
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $item['nama_produk'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="flex items-center">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stok'] }}" class="w-20 px-2 py-1 border border-gray-300 rounded-md text-center">
                        </form>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900" data-subtotal>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-8 bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <span class="text-lg font-semibold text-gray-900">Total</span>
            <span class="text-2xl font-bold text-green-600" id="grand-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
        </div>
        <a href="{{ route('checkout.index') }}" class="block w-full text-center bg-green-600 text-white py-3 rounded-md hover:bg-green-700">
            Lanjutkan ke Checkout
        </a>
    </div>
    @else
    <div class="text-center py-12">
        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <p class="mt-4 text-gray-500">Keranjang Anda kosong</p>
        <a href="{{ route('home') }}" class="mt-4 inline-block bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
            Lanjutkan Belanja
        </a>
    </div>
    @endif
</div>
@endsection

