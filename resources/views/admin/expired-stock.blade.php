@extends('layouts.app')

@section('title', 'Monitoring Kadaluarsa')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Monitoring Kadaluarsa</h1>
            <p class="text-gray-500 mt-1">Batch stok yang hampir/sudah kadaluarsa</p>
        </div>

        <div class="flex gap-3">
            <div class="px-4 py-2 rounded-xl bg-red-50 border border-red-100">
                <p class="text-xs text-red-600">Sudah Kadaluarsa</p>
                <p class="text-lg font-bold text-red-700">{{ $summary['expired_count'] }}</p>
            </div>
            <div class="px-4 py-2 rounded-xl bg-yellow-50 border border-yellow-100">
                <p class="text-xs text-yellow-700">Hampir Kadaluarsa</p>
                <p class="text-lg font-bold text-yellow-800">{{ $summary['near_count'] }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow border border-gray-100 p-5 mb-6">
        <form method="GET" action="{{ route('admin.expired-stock') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
                    <option value="near" {{ $status === 'near' ? 'selected' : '' }}>Hampir Kadaluarsa</option>
                    <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Sudah Kadaluarsa</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Hampir Kadaluarsa (hari)</label>
                <input type="number" min="1" name="days" value="{{ $days }}" class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Filter</button>
                <a href="{{ route('admin.expired-stock') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Batch</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Supplier</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PO</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Sisa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kadaluarsa</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($batches as $batch)
                        @php($isExpired = $batch->expired_at && $batch->expired_at->isPast())
                        <tr class="{{ $isExpired ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-900">{{ $batch->product?->nama_produk ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $batch->product?->kategori ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $batch->batch_code }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $batch->supplier?->nama_supplier ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                @if($batch->purchase)
                                    <a href="{{ route('admin.purchases.show', $batch->purchase) }}" class="text-blue-600 hover:text-blue-700 font-medium">{{ $batch->purchase->no_po }}</a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $isExpired ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $batch->qty_remaining }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($batch->expired_at)
                                    <div class="flex flex-col">
                                        <span class="font-semibold {{ $isExpired ? 'text-red-700' : 'text-yellow-800' }}">{{ $batch->expired_at->format('d M Y') }}</span>
                                        <span class="text-xs {{ $isExpired ? 'text-red-600' : 'text-gray-500' }}">
                                            {{ $isExpired ? 'Sudah kadaluarsa' : 'Belum kadaluarsa' }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">Tidak ada data batch kadaluarsa</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($batches, 'links'))
            <div class="p-4 border-t border-gray-100">
                {{ $batches->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
