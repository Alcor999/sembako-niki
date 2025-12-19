@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Laporan Penjualan</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Daily Sales -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Penjualan Harian (30 Hari Terakhir)</h2>
            <div class="overflow-y-auto max-h-96">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Order</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($daily_sales as $daily)
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900">{{ \Carbon\Carbon::parse($daily->date)->format('d M Y') }}</td>
                            <td class="px-4 py-2 text-sm text-gray-500">{{ $daily->count }}</td>
                            <td class="px-4 py-2 text-sm font-medium text-gray-900">Rp {{ number_format($daily->total, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Best Sellers -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Produk Terlaris</h2>
            <div class="space-y-4">
                @foreach($best_sellers as $product)
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $product->nama_produk }}</h3>
                        <p class="text-sm text-gray-500">Terjual: {{ $product->total_sold }} {{ $product->satuan }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Harga</p>
                        <p class="font-bold text-green-600">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

