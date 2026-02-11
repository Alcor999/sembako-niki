@extends('layouts.app')

@section('title', 'Detail PO')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $purchase->no_po }}</h1>
            <p class="text-gray-600 mt-1">Supplier: {{ $purchase->supplier->nama_supplier }}</p>
        </div>
        <div class="flex gap-2">
            @if($purchase->status === 'draft')
            <a href="{{ route('admin.purchases.edit', $purchase) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Edit</a>
            @endif
            <a href="{{ route('admin.purchases.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">Kembali</a>
        </div>
    </div>

    <!-- Status Info -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-600">Tanggal PO</p>
            <p class="text-lg font-bold text-gray-900">{{ $purchase->tanggal_po->format('d M Y') }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-600">Status</p>
            <span class="text-lg font-bold rounded-full
                @if($purchase->status === 'draft') text-gray-800
                @elseif($purchase->status === 'ordered') text-blue-800
                @elseif($purchase->status === 'received') text-green-800
                @else text-red-800
                @endif">
                {{ ucfirst($purchase->status) }}
            </span>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-600">Total Item</p>
            <p class="text-lg font-bold text-gray-900">{{ $purchase->items->count() }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-4">
            <p class="text-sm text-gray-600">Total PO</p>
            <p class="text-lg font-bold text-green-600">Rp {{ number_format($purchase->total, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Items -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-900">Item PO</h2>
            @if($purchase->status === 'draft')
            <button class="text-green-600 hover:text-green-700 text-sm font-medium" onclick="showAddItemForm()">+ Tambah Item</button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">HPP/Unit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        @if($purchase->status === 'draft')<th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($purchase->items as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            @if($item->product)
                                {{ $item->product->nama_produk }}
                            @else
                                <span class="text-red-600">Produk Tidak Ditemukan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->qty }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($purchase->status === 'draft')
                                <div class="flex items-center gap-2">
                                    <input type="number" step="0.01" value="{{ $item->hpp }}" onchange="updateHpp({{ $item->id }}, this.value)" class="w-24 px-2 py-1 border border-gray-300 rounded text-sm">
                                    <span class="text-xs text-gray-500">Rp</span>
                                </div>
                            @else
                                Rp {{ number_format($item->hpp, 0, ',', '.') }}
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        @if($purchase->status === 'draft')
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <form action="{{ route('admin.purchases.remove-item', ['purchase' => $purchase, 'item' => $item]) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 text-sm">Hapus</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $purchase->status === 'draft' ? 5 : 4 }}" class="px-6 py-4 text-center text-gray-500">Belum ada item</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchase->status === 'draft')
        <!-- Add Item Form (Hidden) -->
        <div id="addItemForm" class="p-6 border-t border-gray-200 hidden">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tambah Item</h3>
            <form action="{{ route('admin.purchases.add-item', $purchase) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Produk</label>
                        <select name="product_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($supplier_products as $sp)
                                @if($sp->product)
                                <option value="{{ $sp->product_id }}">{{ $sp->product->nama_produk }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Qty</label>
                        <input type="number" name="qty" required min="1" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">HPP/Unit</label>
                        <input type="number" name="hpp" required step="0.01" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="hideAddItemForm()" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Simpan Item</button>
                </div>
            </form>
        </div>
        @endif
    </div>

    <!-- Update Status -->
    @if($purchase->status !== 'received' && $purchase->status !== 'cancelled')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Update Status</h2>
        <form action="{{ route('admin.purchases.update-status', $purchase) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="flex gap-4">
                <select id="purchaseStatusSelect" name="status" required class="flex-1 px-3 py-2 border border-gray-300 rounded-md">
                    <option value="draft" {{ $purchase->status === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="ordered" {{ $purchase->status === 'ordered' ? 'selected' : '' }}>Ordered</option>
                    <option value="received" {{ $purchase->status === 'received' ? 'selected' : '' }}>Received</option>
                    <option value="cancelled" {{ $purchase->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Update Status</button>
            </div>

            <div id="receiveFields" class="hidden border border-gray-200 rounded-md p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terima</label>
                        <input type="date" name="tanggal_terima" value="{{ now()->toDateString() }}" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-sm font-medium text-gray-700 mb-2">Tanggal Kadaluarsa per Item (Opsional)</p>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kadaluarsa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach($purchase->items as $item)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900">
                                        {{ $item->product?->nama_produk ?? 'Produk Tidak Ditemukan' }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-600">{{ $item->qty }}</td>
                                    <td class="px-4 py-2">
                                        <input type="date" name="expired_at[{{ $item->id }}]" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </div>
    @endif
</div>

<script>
function showAddItemForm() {
    document.getElementById('addItemForm').classList.remove('hidden');
}
function hideAddItemForm() {
    document.getElementById('addItemForm').classList.add('hidden');
}
function updateHpp(itemId, hpp) {
    fetch(`/admin/purchases/items/${itemId}/update-hpp`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({hpp: hpp})
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => console.error('Error:', error));
}

function syncReceiveFields() {
    const select = document.getElementById('purchaseStatusSelect');
    const receiveFields = document.getElementById('receiveFields');
    if (!select || !receiveFields) return;

    receiveFields.classList.toggle('hidden', select.value !== 'received');
}

document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('purchaseStatusSelect');
    if (!select) return;

    syncReceiveFields();
    select.addEventListener('change', syncReceiveFields);
});
</script>
@endsection
