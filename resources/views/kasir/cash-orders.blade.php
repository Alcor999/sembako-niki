@extends('layouts.app')

@section('title', 'Pesanan Cash Pending')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Pesanan Cash Pending</h1>
            <p class="text-gray-500 mt-1">Konfirmasi pembayaran cash dari customer</p>
        </div>
        <a href="{{ route('kasir.dashboard') }}" class="flex items-center text-gray-600 hover:text-gray-900">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 rounded-xl p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-green-800 font-medium">{{ session('success') }}</p>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-red-800 font-medium">{{ session('error') }}</p>
        </div>
    </div>
    @endif

    @if($pending_orders->count() > 0)
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-orange-50">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-xl mr-4">
                    <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $pending_orders->total() }} Pesanan Menunggu</h2>
                    <p class="text-gray-600 text-sm">Pesanan akan otomatis batal jika tidak dibayar dalam 24 jam</p>
                </div>
            </div>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach($pending_orders as $order)
            <div class="p-6 hover:bg-gray-50 transition-colors">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Order Info -->
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="font-bold text-gray-900 text-lg">{{ $order->kode_transaksi }}</h3>
                            @if($order->tipe_pengiriman === 'pickup')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                🏪 Pickup di Toko
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                🚚 Dikirim
                            </span>
                            @endif
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">Customer</span>
                                <p class="font-medium text-gray-900">{{ $order->user->name }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Waktu Order</span>
                                <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Usia Order</span>
                                <p class="font-medium {{ $order->created_at->diffInHours(now()) > 12 ? 'text-red-600' : 'text-gray-900' }}">
                                    {{ $order->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-500">Items</span>
                                <p class="font-medium text-gray-900">{{ $order->transactionDetails->count() }} produk</p>
                            </div>
                        </div>
                        
                        <!-- Order Items Preview -->
                        <div class="mt-3 text-sm text-gray-600">
                            @foreach($order->transactionDetails->take(3) as $detail)
                            <span class="inline-block bg-gray-100 rounded px-2 py-1 mr-2 mb-1">
                                {{ $detail->qty }}x {{ Str::limit($detail->product->nama_produk, 20) }}
                            </span>
                            @endforeach
                            @if($order->transactionDetails->count() > 3)
                            <span class="text-gray-400">+{{ $order->transactionDetails->count() - 3 }} lainnya</span>
                            @endif
                        </div>
                    </div>

                    <!-- Price & Action -->
                    <div class="flex items-center gap-6">
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Total Bayar</p>
                            <p class="text-2xl font-bold text-green-600">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</p>
                            @if($order->ongkir > 0)
                            <p class="text-xs text-gray-500">(termasuk ongkir Rp {{ number_format($order->ongkir, 0, ',', '.') }})</p>
                            @endif
                        </div>
                        
                        <button type="button" 
                                onclick="openConfirmModal('{{ $order->id }}', '{{ $order->kode_transaksi }}', '{{ $order->user->name }}', 'Rp {{ number_format($order->total_bayar, 0, ',', '.') }}')"
                                class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-bold rounded-xl hover:from-green-600 hover:to-green-700 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <span class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Konfirmasi Bayar
                            </span>
                        </button>
                        
                        <!-- Hidden form for each order -->
                        <form id="confirm-form-{{ $order->id }}" action="{{ route('kasir.confirm-cash', $order) }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($pending_orders->hasPages())
        <div class="p-6 border-t border-gray-100">
            {{ $pending_orders->links() }}
        </div>
        @endif
    </div>
    @else
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-12 text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Tidak Ada Pesanan Pending</h3>
        <p class="text-gray-500 mb-6">Semua pesanan cash sudah dikonfirmasi</p>
        <a href="{{ route('kasir.dashboard') }}" class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700 transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>
    @endif
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeConfirmModal()"></div>

        <!-- Center modal -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-6 pt-6 pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-green-100 sm:mx-0 sm:h-16 sm:w-16">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-6 sm:text-left flex-1">
                        <h3 class="text-xl font-bold text-gray-900" id="modal-title">
                            Konfirmasi Pembayaran Cash
                        </h3>
                        <div class="mt-4 space-y-3">
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-500">Kode Transaksi</span>
                                    <span id="modal-kode" class="font-bold text-gray-900">-</span>
                                </div>
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-500">Customer</span>
                                    <span id="modal-customer" class="font-medium text-gray-900">-</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500">Total Bayar</span>
                                    <span id="modal-total" class="text-xl font-bold text-green-600">-</span>
                                </div>
                            </div>
                            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                                <div class="flex items-start">
                                    <svg class="w-5 h-5 text-yellow-600 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <p class="text-sm text-yellow-800">
                                        Pastikan customer sudah menyerahkan uang <strong>sebelum</strong> mengkonfirmasi pembayaran ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse gap-3">
                <button type="button" id="confirmBtn" onclick="submitConfirmForm()"
                        class="w-full inline-flex justify-center items-center rounded-xl border border-transparent shadow-lg px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-base font-bold text-white hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:w-auto transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Ya, Konfirmasi Pembayaran
                </button>
                <button type="button" onclick="closeConfirmModal()"
                        class="mt-3 w-full inline-flex justify-center items-center rounded-xl border-2 border-gray-300 shadow-sm px-6 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:mt-0 sm:w-auto transition-all">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentOrderId = null;

    function openConfirmModal(orderId, kode, customer, total) {
        currentOrderId = orderId;
        document.getElementById('modal-kode').textContent = kode;
        document.getElementById('modal-customer').textContent = customer;
        document.getElementById('modal-total').textContent = total;
        document.getElementById('confirmModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        currentOrderId = null;
    }

    function submitConfirmForm() {
        if (currentOrderId) {
            document.getElementById('confirm-form-' + currentOrderId).submit();
        }
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeConfirmModal();
        }
    });
</script>
@endsection
