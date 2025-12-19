@extends('layouts.app')

@section('title', 'Pembayaran')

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

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-blue-800">
                <strong>⚠️ Simulator Mode:</strong> Klik tombol di bawah untuk membuka popup Midtrans. Setelah popup tertutup, pembayaran otomatis dianggap berhasil.
            </p>
        </div>

        <button id="pay-button" onclick="simulatePayment()" class="w-full bg-green-600 text-white py-3 rounded-md hover:bg-green-700 text-lg font-medium">
            Bayar Sekarang
        </button>

        <p class="text-center text-gray-500 text-sm mt-4">
            Anda akan diarahkan ke simulasi pembayaran Midtrans
        </p>
    </div>
</div>

<!-- Modal Simulator Midtrans -->
<div id="midtrans-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Midtrans Payment</h3>
                <p class="text-gray-600">Simulasi Pembayaran</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Order ID:</span>
                        <span class="font-mono text-sm">{{ $transaction->kode_transaksi }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Amount:</span>
                        <span class="font-bold">Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-yellow-800 text-center">
                    <strong>Note:</strong> Ini adalah simulasi pembayaran. Setelah popup tertutup, status pembayaran otomatis "Lunas".
                </p>
            </div>

            <div class="space-y-3">
                <button onclick="completePayment()" class="w-full bg-green-600 text-white py-3 rounded-md hover:bg-green-700 font-medium">
                    ✓ Simulasi Pembayaran Berhasil
                </button>
                <button onclick="closeModal()" class="w-full bg-gray-300 text-gray-700 py-3 rounded-md hover:bg-gray-400 font-medium">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function simulatePayment() {
    document.getElementById('midtrans-modal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('midtrans-modal').classList.add('hidden');
}

function completePayment() {
    // Update status jadi paid
    fetch('{{ route('transactions.mark-as-paid', $transaction) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    }).then(() => {
        // Redirect ke halaman transaksi
        window.location.href = '{{ route('transactions.show', $transaction) }}';
    });
}

// Close modal on outside click
document.getElementById('midtrans-modal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endsection

