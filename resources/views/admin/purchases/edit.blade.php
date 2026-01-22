@extends('layouts.app')

@section('title', 'Edit PO')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Edit PO: {{ $purchase->no_po }}</h1>
        <a href="{{ route('admin.purchases.show', $purchase) }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">Kembali</a>
    </div>

    @if($purchase->status !== 'draft')
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-8">
        <p class="text-yellow-800 font-semibold">⚠️ Hanya PO dengan status "Draft" yang dapat diedit. Status PO ini adalah: <strong>{{ ucfirst($purchase->status) }}</strong></p>
    </div>
    @else

    <form action="{{ route('admin.purchases.update', $purchase) }}" method="POST" class="bg-white rounded-lg shadow p-8">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Supplier -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Supplier</label>
                <div class="px-4 py-2 bg-gray-50 border border-gray-300 rounded-md text-gray-900">
                    {{ $purchase->supplier->nama_supplier }}
                </div>
                <p class="text-xs text-gray-500 mt-1">Supplier tidak dapat diubah. Buat PO baru jika ingin mengganti supplier.</p>
            </div>

            <!-- No PO -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. PO</label>
                <div class="px-4 py-2 bg-gray-50 border border-gray-300 rounded-md text-gray-900">
                    {{ $purchase->no_po }}
                </div>
                <p class="text-xs text-gray-500 mt-1">Nomor PO tidak dapat diubah.</p>
            </div>

            <!-- Tanggal PO -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tanggal_po" class="block text-sm font-medium text-gray-700 mb-2">Tanggal PO</label>
                    <input type="date" id="tanggal_po" name="tanggal_po" value="{{ $purchase->tanggal_po->format('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('tanggal_po')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Terima -->
                <div>
                    <label for="tanggal_terima" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terima (Opsional)</label>
                    <input type="date" id="tanggal_terima" name="tanggal_terima" value="{{ $purchase->tanggal_terima?->format('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('tanggal_terima')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Keterangan -->
            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $purchase->keterangan }}</textarea>
                @error('keterangan')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Total -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Total PO</label>
                <div class="px-4 py-2 bg-gray-50 border border-gray-300 rounded-md text-gray-900 font-semibold text-lg">
                    Rp {{ number_format($purchase->total, 0, ',', '.') }}
                </div>
                <p class="text-xs text-gray-500 mt-1">Total dihitung otomatis dari item. Edit item dari halaman detail.</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-4 mt-8 pt-8 border-t border-gray-200">
            <a href="{{ route('admin.purchases.show', $purchase) }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Simpan Perubahan</button>
        </div>
    </form>

    @endif
</div>
@endsection
