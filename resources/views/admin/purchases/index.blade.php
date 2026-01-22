@extends('layouts.app')

@section('title', 'Purchase Order')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Purchase Order</h1>
        <a href="{{ route('admin.purchases.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
            + Buat PO
        </a>
    </div>

    @if($purchases->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500 mb-4">Belum ada purchase order</p>
            <a href="{{ route('admin.purchases.create') }}" class="text-green-600 hover:text-green-700">Buat PO pertama</a>
        </div>
    @else
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No PO</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal PO</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($purchases as $po)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $po->no_po }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $po->supplier->nama_supplier }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $po->tanggal_po->format('d M Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full
                                @if($po->status === 'draft') bg-gray-100 text-gray-800
                                @elseif($po->status === 'ordered') bg-blue-100 text-blue-800
                                @elseif($po->status === 'received') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($po->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.purchases.show', $po) }}" class="text-blue-600 hover:text-blue-700">Lihat</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $purchases->links() }}
        </div>
    @endif
</div>
@endsection
