@extends('layouts.app')

@section('title', 'Nota Transaksi')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <!-- Print button -->
        <div class="text-right mb-4 print:hidden">
            <button onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Cetak Nota
            </button>
            <a href="{{ route('kasir.dashboard') }}" class="ml-2 bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                Kembali
            </a>
        </div>

        <!-- Receipt Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Toko Sembako</h1>
            <p class="text-gray-600">Jl. Toko Sembako No. 123</p>
            <p class="text-gray-600">Telp: (021) 1234567</p>
            <hr class="my-4">
        </div>

        <!-- Transaction Info -->
        <div class="mb-6">
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Kode Transaksi:</span>
                <span class="font-semibold">{{ $transaction->kode_transaksi }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Tanggal:</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Kasir:</span>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>

        <hr class="my-4">

        <!-- Transaction Details -->
        <div class="mb-6">
            @foreach($transaction->transactionDetails as $detail)
            <div class="flex justify-between py-2">
                <div class="flex-1">
                    <p class="font-semibold">{{ $detail->product->nama_produk }}</p>
                    <p class="text-sm text-gray-600">{{ $detail->qty }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                </div>
                <p class="font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
            </div>
            @endforeach
        </div>

        <hr class="my-4">

        <!-- Total -->
        <div class="mb-6">
            <div class="flex justify-between text-xl font-bold">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        <hr class="my-4">

        <!-- Footer -->
        <div class="text-center text-gray-600">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p class="text-sm mt-2">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
        </div>
    </div>
</div>

<style>
    @media print {
        .print\:hidden {
            display: none;
        }
    }
</style>
@endsection

