@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Detail Pesanan</h1>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Pesanan</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Kode Transaksi</p>
                <p class="font-semibold text-gray-900">{{ $transaction->kode_transaksi }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Tanggal</p>
                <p class="font-semibold text-gray-900">{{ $transaction->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Status Pembayaran</p>
                <p class="font-semibold">
                    @if($transaction->status_pembayaran == 'paid')
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Lunas</span>
                    @elseif($transaction->status_pembayaran == 'pending')
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Gagal</span>
                    @endif
                </p>
            </div>
            @if($transaction->tipe_pengiriman != 'pickup')
            <div>
                <p class="text-sm text-gray-600">Status Pengiriman</p>
                <p class="font-semibold">
                    @if($transaction->status_pengiriman == 'selesai')
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                    @elseif($transaction->status_pengiriman == 'dikirim')
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Dikirim</span>
                    @elseif($transaction->status_pengiriman == 'dikemas')
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Dikemas</span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Menunggu</span>
                    @endif
                </p>
            </div>
            @endif
            <div>
                <p class="text-sm text-gray-600">Metode Pembayaran</p>
                <p class="font-semibold text-gray-900">
                    @if($transaction->metode_pembayaran == 'cash')
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Cash
                        </span>
                    @else
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            Payment Gateway
                        </span>
                    @endif
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Tipe Pengiriman</p>
                <p class="font-semibold text-gray-900">
                    @if($transaction->tipe_pengiriman == 'pickup')
                        <span class="inline-flex items-center">
                            <span class="mr-1">🏪</span> Ambil di Toko
                        </span>
                    @else
                        <span class="inline-flex items-center">
                            <span class="mr-1">🚚</span> Dikirim
                        </span>
                    @endif
                </p>
            </div>
            @if($transaction->resi_pengiriman)
            <div>
                <p class="text-sm text-gray-600">No. Resi</p>
                <p class="font-semibold text-gray-900">{{ $transaction->resi_pengiriman }}</p>
            </div>
            @endif
        </div>
        
        <!-- Print Receipt Button for Cash -->
        @if($transaction->metode_pembayaran == 'cash')
        <div class="mt-6 pt-4 border-t border-gray-200">
            <a href="{{ route('checkout.cash-receipt', $transaction) }}" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 transition-all shadow-md hover:shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak Struk
            </a>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-900">Detail Pesanan</h2>
        </div>
        <div class="p-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($transaction->transactionDetails as $detail)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $detail->product->nama_produk }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $detail->qty }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-6 flex justify-end">
                <div class="w-64 space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Ongkir</span>
                        <span>Rp {{ number_format($transaction->ongkir, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span class="text-green-600">Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('transactions.index') }}" class="text-green-600 hover:text-green-700">
            ← Kembali ke Riwayat Pesanan
        </a>
    </div>
</div>
@endsection


