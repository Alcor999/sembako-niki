@extends('layouts.app')

@section('title', 'Prediksi Stok')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Prediksi Stok (7 Hari)</h1>

    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Min Stok</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Avg Harian</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hari s/d Habis</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($predictions as $row)
                    @php($p = $row['product'])
                    <tr class="{{ ((($row['current_stock'] ?? $p->stok) <= $p->min_stok) || (($row['days_to_stockout'] ?? 9999) <= 7)) ? 'bg-red-50' : '' }}">
                        <td class="px-4 py-3">{{ $p->nama_produk }}</td>
                        <td class="px-4 py-3">{{ $row['current_stock'] ?? $p->stok }}</td>
                        <td class="px-4 py-3">{{ $p->min_stok }}</td>
                        <td class="px-4 py-3">{{ number_format($row['avg_daily_sold'], 2) }}</td>
                        <td class="px-4 py-3">{{ $row['days_to_stockout'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

