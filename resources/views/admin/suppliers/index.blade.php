@extends('layouts.app')

@section('title', 'Kelola Supplier')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Kelola Supplier</h1>
        <a href="{{ route('admin.suppliers.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
            + Tambah Supplier
        </a>
    </div>

    @if($suppliers->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <p class="text-gray-500 mb-4">Belum ada supplier</p>
            <a href="{{ route('admin.suppliers.create') }}" class="text-green-600 hover:text-green-700">Tambah supplier pertama</a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($suppliers as $supplier)
            <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $supplier->nama_supplier }}</h3>
                        <p class="text-sm text-gray-500">{{ $supplier->kota }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="text-blue-600 hover:text-blue-700">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path></svg>
                        </a>
                        <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="space-y-2 mb-4 text-sm text-gray-600">
                    <p><strong>Kontak:</strong> {{ $supplier->kontak }}</p>
                    <p><strong>Email:</strong> {{ $supplier->email ?? '-' }}</p>
                    <p><strong>Produk:</strong> {{ $supplier->products->count() }} item</p>
                </div>

                <a href="{{ route('admin.suppliers.show', $supplier) }}" class="block w-full text-center bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 text-sm">
                    Lihat Detail
                </a>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $suppliers->links() }}
        </div>
    @endif
</div>
@endsection
