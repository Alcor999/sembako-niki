@extends('layouts.app')

@section('title', 'Catat Stok')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Catat Stok Barang</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('stok-barang.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <div>
                    <label for="product_id" class="block text-sm font-medium text-gray-700">Produk</label>
                    <select name="product_id" id="product_id" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tipe" class="block text-sm font-medium text-gray-700">Tipe</label>
                    <select name="tipe" id="tipe" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="masuk">Masuk</option>
                        <option value="keluar">Keluar</option>
                    </select>
                </div>

                <div id="expiredAtWrap">
                    <label for="expired_at" class="block text-sm font-medium text-gray-700">Tanggal Kadaluarsa (Opsional)</label>
                    <input type="date" name="expired_at" id="expired_at" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500">
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-medium text-gray-700">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" required min="1" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500">
                </div>

                <div>
                    <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" rows="3" class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-green-500 focus:border-green-500" placeholder="Keterangan catatan stok"></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('stok-barang.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function syncExpiredAt() {
    const tipe = document.getElementById('tipe');
    const wrap = document.getElementById('expiredAtWrap');
    if (!tipe || !wrap) return;

    wrap.style.display = tipe.value === 'masuk' ? 'block' : 'none';
}

document.addEventListener('DOMContentLoaded', () => {
    syncExpiredAt();
    document.getElementById('tipe')?.addEventListener('change', syncExpiredAt);
});
</script>
@endsection
