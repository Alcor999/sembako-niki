@extends('layouts.app')

@section('title', 'Struk Digital - Pembayaran Cash')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50 py-8">
    <div class="max-w-2xl mx-auto px-4">
        <!-- Success Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4 animate-bounce">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pesanan Berhasil Dibuat!</h1>
            <p class="text-gray-600">Tunjukkan struk ini ke kasir untuk menyelesaikan pembayaran</p>
        </div>

        <!-- Receipt Card -->
        <div id="receipt-card" class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Receipt Header -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 text-center">
                <h2 class="text-2xl font-bold mb-1">Toko Sembako Niki</h2>
                <p class="text-green-100 text-sm">Jl. Contoh Alamat No. 123, Kota</p>
                <p class="text-green-100 text-sm">Telp: (021) 12345678</p>
            </div>

            <!-- QR Code Section -->
            <div class="p-6 text-center border-b border-dashed border-gray-300">
                <div class="inline-block bg-white p-4 rounded-xl shadow-inner border-2 border-gray-100">
                    <div id="qrcode" class="mx-auto"></div>
                </div>
                <p class="mt-4 text-sm text-gray-500">Scan QR atau sebutkan kode di bawah</p>
                <div class="mt-2 inline-block bg-gray-100 px-4 py-2 rounded-lg">
                    <p class="font-mono text-lg font-bold text-gray-800">{{ $transaction->kode_transaksi }}</p>
                </div>
            </div>

            <!-- Transaction Info -->
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Tanggal</span>
                        <p class="font-medium text-gray-900">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500">Customer</span>
                        <p class="font-medium text-gray-900">{{ $transaction->user->name }}</p>
                    </div>
                    <div>
                        <span class="text-gray-500">Metode Pembayaran</span>
                        <p class="font-medium text-gray-900">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                💵 Bayar di Kasir
                            </span>
                        </p>
                    </div>
                    <div>
                        <span class="text-gray-500">Pengambilan</span>
                        <p class="font-medium text-gray-900">
                            @if($transaction->tipe_pengiriman === 'pickup')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                🏪 Pickup di Toko
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                🚚 Dikirim
                            </span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Items List -->
            <div class="p-6 border-b border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-4">Detail Pesanan</h3>
                <div class="space-y-3">
                    @foreach($transaction->transactionDetails as $detail)
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">{{ $detail->product->nama_produk }}</p>
                            <p class="text-sm text-gray-500">{{ $detail->qty }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-medium text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Totals -->
            <div class="p-6 bg-gray-50">
                <div class="space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Ongkir {{ $transaction->tipe_pengiriman === 'pickup' ? '(Gratis Pickup)' : '' }}</span>
                        <span>Rp {{ number_format($transaction->ongkir, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-gray-300 pt-3 mt-3">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900">TOTAL BAYAR</span>
                            <span class="text-2xl font-bold text-green-600">Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="px-6 py-4 bg-yellow-50 border-t border-yellow-200">
                <div class="flex items-center justify-center">
                    <svg class="w-5 h-5 text-yellow-600 mr-2 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-yellow-800 font-medium">Menunggu Pembayaran di Kasir</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="p-6 text-center text-gray-500 text-sm border-t border-gray-200">
                <p>Struk ini berlaku sebagai bukti pesanan.</p>
                <p>Silakan tunjukkan ke kasir untuk pembayaran.</p>
                <p class="mt-2 text-xs text-gray-400">Pesanan akan otomatis dibatalkan jika tidak dibayar dalam 24 jam</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-col sm:flex-row gap-4 print:hidden">
            <button onclick="window.print()" class="flex-1 flex items-center justify-center px-6 py-3 bg-white border-2 border-green-500 text-green-600 rounded-xl font-semibold hover:bg-green-50 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak Struk
            </button>
            <button onclick="shareReceipt()" class="flex-1 flex items-center justify-center px-6 py-3 bg-white border-2 border-blue-500 text-blue-600 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                </svg>
                Bagikan
            </button>
            <a href="{{ route('home') }}" class="flex-1 flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-semibold hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        <!-- Riwayat Link -->
        <div class="mt-4 text-center print:hidden">
            <a href="{{ route('transactions.index') }}" class="text-green-600 hover:text-green-700 font-medium">
                Lihat Riwayat Pesanan →
            </a>
        </div>
    </div>
</div>

<!-- QR Code Library -->
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js"></script>
<script>
    // Generate QR Code
    document.addEventListener('DOMContentLoaded', function() {
        var qr = qrcode(0, 'M');
        qr.addData('{{ $transaction->kode_transaksi }}');
        qr.make();
        document.getElementById('qrcode').innerHTML = qr.createImgTag(5, 8);
    });

    // Share function
    function shareReceipt() {
        if (navigator.share) {
            navigator.share({
                title: 'Struk Pembayaran - {{ $transaction->kode_transaksi }}',
                text: 'Pesanan di Toko Sembako Niki\nTotal: Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}\nKode: {{ $transaction->kode_transaksi }}',
                url: window.location.href
            });
        } else {
            // Fallback - copy to clipboard
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Link struk telah disalin ke clipboard!');
            });
        }
    }
</script>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #receipt-card, #receipt-card * {
            visibility: visible;
        }
        #receipt-card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
        }
        .print\:hidden {
            display: none !important;
        }
    }
</style>
@endsection
