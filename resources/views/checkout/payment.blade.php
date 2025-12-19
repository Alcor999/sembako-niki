@extends('layouts.app')

@section('title', 'Pembayaran')

@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    // Payment button click handler
    document.getElementById('pay-button').addEventListener('click', function() {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                // Update status jadi paid via endpoint
                fetch('{{ route('transactions.mark-as-paid', $transaction) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                }).then(() => {
                    // Redirect ke transaksi
                    window.location.href = '{{ route('transactions.show', $transaction) }}';
                });
            },
            onPending: function(result) {
                alert('Pembayaran masih pending. Silakan selesaikan pembayaran.');
            },
            onError: function(result) {
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: function() {
                alert('Pembayaran dibatalkan.');
            }
        });
    });
</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Pembayaran</h1>

    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <div class="text-center mb-8">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Pesanan Anda Telah Dibuat</h2>
            <p class="text-gray-600">Kode Transaksi: <strong>{{ $transaction->kode_transaksi }}</strong></p>
        </div>

        <div class="border-t border-b py-6 my-6">
            <div class="space-y-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Pembayaran</span>
                    <span class="text-xl font-bold text-green-600">Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Metode Pembayaran</span>
                    <span class="font-medium">{{ ucfirst($transaction->metode_pembayaran) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-yellow-800">
                <strong>Catatan:</strong> Klik tombol di bawah ini untuk menyelesaikan pembayaran. Setelah pembayaran berhasil, pesanan Anda akan diproses.
            </p>
        </div>

        <button id="pay-button" class="w-full bg-green-600 text-white py-3 rounded-md hover:bg-green-700 text-lg font-medium">
            Bayar Sekarang
        </button>

        <p class="text-center text-gray-500 text-sm mt-4">
            Anda akan diarahkan ke halaman pembayaran Midtrans
        </p>
    </div>
</div>
@endsection

