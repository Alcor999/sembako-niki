@extends('layouts.app')

@section('title', 'Transaksi Offline')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Transaksi Offline</h1>
            <p class="text-gray-500 mt-1">Buat transaksi penjualan langsung di toko</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-6 py-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Form Transaksi</h2>
                        <p class="text-green-100 text-sm">Tambahkan produk ke keranjang</p>
                    </div>
                </div>
            </div>

            <form id="transactionForm" action="{{ route('kasir.offline-transaction.store') }}" method="POST" class="p-6">
                @csrf

                <!-- Items Container -->
                <div id="items-container" class="space-y-4 mb-6">
                    <div
                        class="item-row flex flex-col sm:flex-row gap-3 p-4 bg-gray-50 rounded-xl border border-gray-200 animate-fade-in">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                            <select name="items[0][product_id]" required
                                class="product-select w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                onchange="calculateTotal()">
                                <option value="">Pilih Produk</option>
                                @foreach($products as $product)
                                    @php($availableStock = $product->availableStock())
                                    <option value="{{ $product->id }}" data-price="{{ $product->harga }}"
                                        data-stock="{{ $availableStock }}">
                                        {{ $product->nama_produk }} - Rp {{ number_format($product->harga, 0, ',', '.') }}
                                        (Stok: {{ $availableStock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-full sm:w-32">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                            <input type="number" name="items[0][qty]" min="1" placeholder="Qty" required
                                class="qty-input w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                                oninput="calculateTotal()">
                        </div>
                        <div class="flex items-end">
                            <button type="button" onclick="removeItem(this)"
                                class="px-4 py-3 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition-all btn-press">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Add Item Button -->
                <button type="button" onclick="addItem()"
                    class="w-full mb-6 px-4 py-3 border-2 border-dashed border-green-400 text-green-600 rounded-xl hover:bg-green-50 font-semibold transition-all flex items-center justify-center btn-press">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Item Lagi
                </button>

                <!-- Total Section -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-6 mb-6">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-medium text-gray-700">Total Perkiraan:</span>
                        <span id="totalDisplay" class="text-3xl font-bold text-green-600">Rp 0</span>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">* Total akan dihitung otomatis berdasarkan item yang dipilih</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('kasir.dashboard') }}"
                        class="flex-1 px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 font-semibold text-center transition-all btn-press">
                        Batal
                    </a>
                    <button type="button" onclick="confirmTransaction()"
                        class="flex-1 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:from-green-600 hover:to-green-700 font-semibold shadow-lg hover:shadow-xl transition-all flex items-center justify-center btn-press">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Proses Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transaction Confirmation Modal -->
    <div id="transactionConfirmModal" class="fixed inset-0 z-50 hidden">
        <div class="modal-backdrop absolute inset-0" onclick="closeTransactionModal()"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full relative animate-scale-in overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white">Konfirmasi Transaksi</h3>
                    </div>
                </div>
                <div class="px-6 py-6">
                    <p class="text-gray-600 mb-4">Apakah Anda yakin ingin memproses transaksi ini?</p>
                    <div class="bg-green-50 rounded-xl p-4">
                        <p class="text-sm text-gray-600">Total Transaksi:</p>
                        <p id="modalTotal" class="text-2xl font-bold text-green-600">Rp 0</p>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end space-x-3">
                    <button type="button" onclick="closeTransactionModal()"
                        class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 font-medium transition-all btn-press">
                        Batal
                    </button>
                    <button type="button" onclick="submitTransaction()"
                        class="px-5 py-2.5 bg-green-500 text-white rounded-xl hover:bg-green-600 font-medium transition-all btn-press flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Ya, Proses</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let itemIndex = 1;
        const products = @json($products);

        function addItem() {
            const container = document.getElementById('items-container');
            const newItem = document.createElement('div');
            newItem.className = 'item-row flex flex-col sm:flex-row gap-3 p-4 bg-gray-50 rounded-xl border border-gray-200 animate-fade-in';
            newItem.innerHTML = `
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                    <select name="items[${itemIndex}][product_id]" required class="product-select w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all" onchange="calculateTotal()">
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            @php($availableStock = $product->availableStock())
                            <option value="{{ $product->id }}" data-price="{{ $product->harga }}" data-stock="{{ $availableStock }}">
                                {{ $product->nama_produk }} - Rp {{ number_format($product->harga, 0, ',', '.') }} (Stok: {{ $availableStock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-32">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                    <input type="number" name="items[${itemIndex}][qty]" min="1" placeholder="Qty" required class="qty-input w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all" oninput="calculateTotal()">
                </div>
                <div class="flex items-end">
                    <button type="button" onclick="removeItem(this)" class="px-4 py-3 bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition-all btn-press">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            `;
            container.appendChild(newItem);
            itemIndex++;
        }

        function removeItem(button) {
            const row = button.closest('.item-row');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                calculateTotal();
            }
        }

        function calculateTotal() {
            let total = 0;
            const rows = document.querySelectorAll('.item-row');

            rows.forEach(row => {
                const select = row.querySelector('.product-select');
                const qtyInput = row.querySelector('.qty-input');

                if (select.value && qtyInput.value) {
                    const selectedOption = select.options[select.selectedIndex];
                    const price = parseFloat(selectedOption.dataset.price) || 0;
                    const qty = parseInt(qtyInput.value) || 0;
                    total += price * qty;
                }
            });

            const formatted = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('totalDisplay').textContent = formatted;
            document.getElementById('modalTotal').textContent = formatted;
        }

        function confirmTransaction() {
            // Validate form first
            const form = document.getElementById('transactionForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            document.getElementById('transactionConfirmModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeTransactionModal() {
            document.getElementById('transactionConfirmModal').classList.add('hidden');
            document.body.style.overflow = '';
        }

        function submitTransaction() {
            const form = document.getElementById('transactionForm');
            const submitBtn = document.querySelector('#transactionConfirmModal button[onclick="submitTransaction()"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memproses...';
            form.submit();
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeTransactionModal();
            }
        });
    </script>
@endsection
