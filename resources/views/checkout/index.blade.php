@extends('layouts.app')

@section('title', 'Checkout')

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tipePengirimanInputs = document.querySelectorAll('input[name="tipe_pengiriman"]');
        const metodePembayaranInputs = document.querySelectorAll('input[name="metode_pembayaran"]');
        const deliveryOptionsSection = document.getElementById('delivery-options');
        const ongkirDisplay = document.getElementById('ongkir-display');
        const totalDisplay = document.getElementById('total-display');
        const subtotal = {{ $total }};
        const ongkirDelivery = {{ $ongkir }};

        function updateTotal() {
            const tipe = document.querySelector('input[name="tipe_pengiriman"]:checked')?.value || 'delivery';
            const ongkir = tipe === 'pickup' ? 0 : ongkirDelivery;
            const total = subtotal + ongkir;
            
            ongkirDisplay.textContent = 'Rp ' + ongkir.toLocaleString('id-ID');
            totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');

            // Update ongkir label
            const ongkirLabel = document.getElementById('ongkir-label');
            if (ongkirLabel) {
                ongkirLabel.textContent = tipe === 'pickup' ? 'Ongkir (Gratis Pickup)' : 'Ongkir';
            }
        }

        tipePengirimanInputs.forEach(input => {
            input.addEventListener('change', updateTotal);
        });

        function refreshVisualState(groupName) {
            document.querySelectorAll(`input[name="${groupName}"]`).forEach(i => {
                const card = i.closest('.option-card');
                if (!card) {
                    return;
                }

                card.classList.remove('ring-2', 'ring-green-500', 'border-green-500', 'bg-green-50');
                card.classList.add('border-gray-200');

                if (i.checked) {
                    card.classList.remove('border-gray-200');
                    card.classList.add('ring-2', 'ring-green-500', 'border-green-500', 'bg-green-50');
                }
            });
        }

        function enforceCashPickup() {
            const metode = document.querySelector('input[name="metode_pembayaran"]:checked')?.value || 'midtrans';
            const pickupInput = document.querySelector('input[name="tipe_pengiriman"][value="pickup"]');
            const deliveryInput = document.querySelector('input[name="tipe_pengiriman"][value="delivery"]');
            const deliveryCard = deliveryInput?.closest('.option-card');

            if (metode === 'cash') {
                if (pickupInput) {
                    pickupInput.checked = true;
                    pickupInput.dispatchEvent(new Event('change'));
                }
                if (deliveryInput) {
                    deliveryInput.disabled = true;
                }
                if (deliveryCard) {
                    deliveryCard.classList.add('opacity-50', 'pointer-events-none');
                }
                if (deliveryOptionsSection) {
                    deliveryOptionsSection.classList.add('hidden');
                }
                refreshVisualState('tipe_pengiriman');
                return;
            }

            if (deliveryInput) {
                deliveryInput.disabled = false;
            }
            if (deliveryCard) {
                deliveryCard.classList.remove('opacity-50', 'pointer-events-none');
            }
            if (deliveryOptionsSection) {
                deliveryOptionsSection.classList.remove('hidden');
            }
        }

        metodePembayaranInputs.forEach(input => {
            input.addEventListener('change', function() {
                enforceCashPickup();
                updateTotal();
                refreshVisualState('metode_pembayaran');
            });
        });

        // Initial update
        enforceCashPickup();
        updateTotal();

        // Card selection effect
        document.querySelectorAll('.option-card').forEach(card => {
            card.addEventListener('click', function() {
                const input = this.querySelector('input[type="radio"]');
                if (input) {
                    if (input.disabled) {
                        return;
                    }
                    input.checked = true;
                    input.dispatchEvent(new Event('change'));
                    
                    // Update visual state
                    const name = input.name;
                    document.querySelectorAll(`input[name="${name}"]`).forEach(i => {
                        i.closest('.option-card').classList.remove('ring-2', 'ring-green-500', 'border-green-500', 'bg-green-50');
                        i.closest('.option-card').classList.add('border-gray-200');
                    });
                    this.classList.remove('border-gray-200');
                    this.classList.add('ring-2', 'ring-green-500', 'border-green-500', 'bg-green-50');
                }
            });
        });

        // Initialize selected states
        document.querySelectorAll('input[type="radio"]:checked').forEach(input => {
            const card = input.closest('.option-card');
            if (card) {
                card.classList.remove('border-gray-200');
                card.classList.add('ring-2', 'ring-green-500', 'border-green-500', 'bg-green-50');
            }
        });
    });
</script>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Summary -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        Detail Pesanan
                    </h2>
                    <div class="space-y-4">
                        @foreach($cartItems as $item)
                        <div class="flex justify-between items-center border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            <div class="flex items-center">
                                @if($item['product']->gambar)
                                <img src="{{ $item['product']->gambar }}" alt="{{ $item['product']->nama_produk }}" class="w-12 h-12 object-cover rounded-lg mr-4">
                                @else
                                <div class="w-12 h-12 bg-gray-200 rounded-lg mr-4 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                @endif
                                <div>
                                    <h3 class="font-medium text-gray-900">{{ $item['product']->nama_produk }}</h3>
                                    <p class="text-sm text-gray-500">{{ $item['quantity'] }} x Rp {{ number_format($item['product']->harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Delivery Options -->
                <div class="bg-white rounded-xl shadow-lg p-6" id="delivery-options">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                        </svg>
                        Pilih Metode Pengambilan
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Pickup Option -->
                        <label class="option-card cursor-pointer border-2 border-gray-200 rounded-xl p-4 transition-all duration-200 hover:border-green-300 hover:shadow-md">
                            <input type="radio" name="tipe_pengiriman" value="pickup" class="hidden">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="font-semibold text-gray-900">Pickup di Toko</h3>
                                    <p class="text-sm text-gray-500 mt-1">Ambil pesanan langsung di toko kami</p>
                                    <p class="text-sm font-semibold text-green-600 mt-2">Gratis!</p>
                                </div>
                            </div>
                        </label>

                        <!-- Delivery Option -->
                        <label class="option-card cursor-pointer border-2 border-gray-200 rounded-xl p-4 transition-all duration-200 hover:border-green-300 hover:shadow-md">
                            <input type="radio" name="tipe_pengiriman" value="delivery" class="hidden" checked>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                                    </svg>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="font-semibold text-gray-900">Dikirim ke Alamat</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ Auth::user()->alamat ?? 'Alamat belum diisi' }}</p>
                                    <p class="text-sm font-semibold text-blue-600 mt-2">Rp {{ number_format($ongkir, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Payment Options -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        Pilih Metode Pembayaran
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Cash Payment -->
                        <label class="option-card cursor-pointer border-2 border-gray-200 rounded-xl p-4 transition-all duration-200 hover:border-green-300 hover:shadow-md">
                            <input type="radio" name="metode_pembayaran" value="cash" class="hidden">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="font-semibold text-gray-900">Bayar di Kasir (Cash)</h3>
                                    <p class="text-sm text-gray-500 mt-1">Bayar tunai saat mengambil pesanan</p>
                                    <div class="flex items-center mt-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                            Struk Digital
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Online Payment -->
                        <label class="option-card cursor-pointer border-2 border-gray-200 rounded-xl p-4 transition-all duration-200 hover:border-green-300 hover:shadow-md">
                            <input type="radio" name="metode_pembayaran" value="midtrans" class="hidden" checked>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="font-semibold text-gray-900">Payment Gateway</h3>
                                    <p class="text-sm text-gray-500 mt-1">Transfer Bank, QRIS, E-Wallet, dll</p>
                                    <div class="flex items-center mt-2 space-x-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">QRIS</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">Transfer</span>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Column - Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal ({{ count($cartItems) }} item)</span>
                            <span class="font-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span id="ongkir-label">Ongkir</span>
                            <span id="ongkir-display" class="font-medium">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-900">Total</span>
                                <span id="total-display" class="text-2xl font-bold text-green-600">Rp {{ number_format($total + $ongkir, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" 
                            onclick="this.disabled=true; this.innerHTML='<svg class=\'animate-spin h-5 w-5 mr-2 inline\' viewBox=\'0 0 24 24\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\'></circle><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\'></path></svg>Memproses...'; this.form.submit();" 
                            class="w-full mt-6 bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-xl hover:from-green-600 hover:to-green-700 font-semibold text-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Proses Pembayaran
                    </button>

                    <p class="text-xs text-gray-500 text-center mt-4">
                        Dengan melanjutkan, Anda menyetujui syarat dan ketentuan yang berlaku
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .option-card {
        position: relative;
    }
    .option-card::after {
        content: '';
        position: absolute;
        top: 12px;
        right: 12px;
        width: 24px;
        height: 24px;
        border: 2px solid #e5e7eb;
        border-radius: 50%;
        transition: all 0.2s;
    }
    .option-card.ring-2::after {
        border-color: #22c55e;
        background-color: #22c55e;
        background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 16 16' fill='white' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='M12.207 4.793a1 1 0 010 1.414l-5 5a1 1 0 01-1.414 0l-2-2a1 1 0 011.414-1.414L6.5 9.086l4.293-4.293a1 1 0 011.414 0z'/%3e%3c/svg%3e");
    }
</style>
@endsection
