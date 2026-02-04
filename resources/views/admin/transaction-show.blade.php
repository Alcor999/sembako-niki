@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Detail Transaksi</h1>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Transaksi</h2>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Kode Transaksi</p>
                <p class="font-semibold text-gray-900">{{ $transaction->kode_transaksi }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Customer</p>
                <p class="font-semibold text-gray-900">{{ $transaction->user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Tanggal</p>
                <p class="font-semibold text-gray-900">{{ $transaction->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Total</p>
                <p class="font-semibold text-green-600">Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Update Status</h2>
        
        @if($transaction->tipe_pengiriman == 'pickup')
        <!-- Pickup - No shipping status needed -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">
                        🏪 Pesanan Pickup - Diambil Langsung di Toko
                    </p>
                    <p class="text-sm text-green-700 mt-1">
                        Status pengiriman tidak berlaku untuk pesanan pickup. Customer mengambil langsung di toko.
                    </p>
                </div>
            </div>
        </div>
        @else
        <!-- Delivery - Show shipping status update form -->
        <form action="{{ route('admin.transactions.updateStatus', $transaction) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="status_pengiriman" class="block text-sm font-medium text-gray-700 mb-2">Status Pengiriman</label>
                    <select name="status_pengiriman" id="status_pengiriman" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="menunggu" {{ $transaction->status_pengiriman == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dikemas" {{ $transaction->status_pengiriman == 'dikemas' ? 'selected' : '' }}>Dikemas</option>
                        <option value="dikirim" {{ $transaction->status_pengiriman == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                        <option value="selesai" {{ $transaction->status_pengiriman == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>

            <!-- Tombol WhatsApp - Hanya muncul untuk transaksi TRX dan status dikirim (setelah update) -->
            @if(str_starts_with($transaction->kode_transaksi, 'TRX') && $transaction->user->no_hp)
            <div id="whatsappButtonContainer" class="mt-4 hidden">
                <a href="#" id="whatsappButton" target="_blank" class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-md transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c0-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    Kirim Notifikasi WhatsApp
                </a>
            </div>
            @endif

            <div class="mt-6">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">
                    Update Status
                </button>
            </div>
        </form>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Detail Pesanan</h2>
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($transaction->transactionDetails as $detail)
                <tr>
                    <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $detail->product->nama_produk }}</td>
                    <td class="px-4 py-2 text-sm text-gray-500">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 text-sm text-gray-500">{{ $detail->qty }}</td>
                    <td class="px-4 py-2 text-sm font-medium text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        <a href="{{ route('admin.transactions') }}" class="text-green-600 hover:text-green-700">
            ← Kembali ke Daftar Transaksi
        </a>
    </div>
</div>

@if(str_starts_with($transaction->kode_transaksi, 'TRX') && $transaction->user->no_hp)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status_pengiriman');
    const whatsappButtonContainer = document.getElementById('whatsappButtonContainer');
    const whatsappButton = document.getElementById('whatsappButton');
    
    // Data transaksi untuk template pesan
    const transactionData = {
        customerName: @json($transaction->user->name),
        phoneNumber: @json($transaction->user->no_hp),
        transactionCode: @json($transaction->kode_transaksi),
        totalBayar: @json($transaction->total_bayar),
        products: @json($transaction->transactionDetails->map(function($detail) {
            return [
                'nama' => $detail->product->nama_produk,
                'qty' => $detail->qty
            ];
        })->all())
    };
    
    // Fungsi untuk membuat template pesan WhatsApp
    function createWhatsAppMessage() {
        let productList = '';
        transactionData.products.forEach(function(product, index) {
            productList += (index + 1) + '. ' + product.nama + ' (x' + product.qty + ')';
            if (index < transactionData.products.length - 1) {
                productList += '\n';
            }
        });
        
        const message = `Halo *${transactionData.customerName}*,

Pesanan Anda dengan kode transaksi *${transactionData.transactionCode}* telah *Dikirim*.

📦 *Detail Barang:*
${productList}

💰 *Total Pembayaran:* Rp ${new Intl.NumberFormat('id-ID').format(transactionData.totalBayar)}

Terima kasih telah berbelanja di toko kami! 🙏

Jika ada pertanyaan, silakan hubungi kami.`;
        
        return encodeURIComponent(message);
    }
    
    // Fungsi untuk format nomor telepon ke format internasional
    function formatPhoneNumber(phone) {
        // Hapus semua karakter non-numerik
        let cleaned = phone.replace(/[^0-9]/g, '');
        
        // Jika nomor dimulai dengan 0, ganti dengan 62 (kode negara Indonesia)
        if (cleaned.startsWith('0')) {
            cleaned = '62' + cleaned.substring(1);
        }
        // Jika nomor sudah dimulai dengan 62, biarkan
        else if (!cleaned.startsWith('62')) {
            // Jika tidak dimulai dengan 62 atau 0, tambahkan 62 di depan
            cleaned = '62' + cleaned;
        }
        
        return cleaned;
    }
    
    // Fungsi untuk update tombol WhatsApp
    function updateWhatsAppButton() {
        // Cek status saat ini dari database (setelah reload)
        const currentStatus = @json($transaction->status_pengiriman);
        
        if (currentStatus === 'dikirim') {
            whatsappButtonContainer.classList.remove('hidden');
            const phoneNumber = formatPhoneNumber(transactionData.phoneNumber);
            const message = createWhatsAppMessage();
            whatsappButton.href = `https://wa.me/${phoneNumber}?text=${message}`;
        } else {
            whatsappButtonContainer.classList.add('hidden');
        }
    }
    
    // Inisialisasi saat halaman dimuat - cek apakah status sudah dikirim
    updateWhatsAppButton();
});
</script>
@endif
@endsection

