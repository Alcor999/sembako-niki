@extends('layouts.app')

@section('title', 'Buat Purchase Order')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Buat Purchase Order</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.purchases.store') }}" method="POST">
            @csrf

            <div class="space-y-6">
                <!-- Supplier Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Supplier</label>
                    <select name="supplier_id" id="supplier_id" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" data-supplier='@json($supplier->products)'>{{ $supplier->nama_supplier }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal PO</label>
                        <input type="date" name="tanggal_po" required value="{{ old('tanggal_po', today()->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500">
                        @error('tanggal_po')<span class="text-red-600 text-sm">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500">{{ old('keterangan') }}</textarea>
                </div>

                <!-- Products List (will show after supplier selection) -->
                <div id="productsSection" class="hidden">
                    <div class="border-t pt-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Daftar Produk Tersedia</h2>
                        <div id="productsList" class="space-y-3 max-h-96 overflow-y-auto"></div>
                    </div>
                </div>

                <!-- Selected Items Summary -->
                <div id="selectedItemsSection" class="hidden">
                    <div class="border-t pt-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Item PO</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 border-b">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Produk</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">HPP/Pcs</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Qty</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Total</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-700">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsTableBody">
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4 pt-4 border-t flex justify-end">
                            <div class="text-lg font-bold">
                                Total: Rp <span id="totalAmount">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-between">
                <a href="{{ route('admin.purchases.index') }}" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Batal</a>
                <button type="submit" id="submitBtn" disabled class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed">Buat PO</button>
            </div>

            <!-- Hidden inputs for items -->
            <div id="itemsContainer"></div>
        </form>
    </div>
</div>

<script>
let selectedItems = {};
const supplierSelect = document.getElementById('supplier_id');
const productsSection = document.getElementById('productsSection');
const selectedItemsSection = document.getElementById('selectedItemsSection');
const productsList = document.getElementById('productsList');
const itemsTableBody = document.getElementById('itemsTableBody');
const itemsContainer = document.getElementById('itemsContainer');
const submitBtn = document.getElementById('submitBtn');
const totalAmountSpan = document.getElementById('totalAmount');

supplierSelect.addEventListener('change', function() {
    selectedItems = {};
    if (this.value) {
        const option = this.options[this.selectedIndex];
        const products = JSON.parse(option.dataset.supplier || '[]');
        
        if (products.length > 0) {
            displayProducts(products);
            productsSection.classList.remove('hidden');
        } else {
            productsSection.classList.add('hidden');
            selectedItemsSection.classList.add('hidden');
        }
    } else {
        productsSection.classList.add('hidden');
        selectedItemsSection.classList.add('hidden');
    }
});

function displayProducts(products) {
    productsList.innerHTML = '';
    
    products.forEach(product => {
        const productHtml = `
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                <div class="grid grid-cols-3 gap-4 items-end">
                    <div>
                        <p class="text-sm font-medium text-gray-700">${product.nama_produk}</p>
                        <p class="text-xs text-gray-500 mt-1">HPP: Rp ${formatNumber(product.pivot.hpp)} | Min Order: ${product.pivot.min_order} pcs</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Qty (min: ${product.pivot.min_order})</label>
                        <input type="number" min="${product.pivot.min_order}" step="1" data-product-id="${product.id}" data-product-name="${product.nama_produk}" data-hpp="${product.pivot.hpp}" data-min-order="${product.pivot.min_order}" class="w-full px-2 py-1 border border-gray-300 rounded text-sm" placeholder="0">
                    </div>
                    <div>
                        <button type="button" onclick="addItemToOrder(${product.id}, '${product.nama_produk}', ${product.pivot.hpp})" class="w-full px-3 py-2 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">+ Pesan</button>
                    </div>
                </div>
            </div>
        `;
        productsList.insertAdjacentHTML('beforeend', productHtml);
    });
}

function addItemToOrder(productId, productName, hpp) {
    const qtyInput = document.querySelector(`input[data-product-id="${productId}"]`);
    const qty = parseInt(qtyInput.value);
    const minOrder = parseInt(qtyInput.dataset.minOrder);
    
    if (!qty || qty < minOrder) {
        alert(`Jumlah order harus minimal ${minOrder} pcs`);
        return;
    }
    
    selectedItems[productId] = {
        id: productId,
        name: productName,
        hpp: hpp,
        qty: qty
    };
    
    updateItemsTable();
    qtyInput.value = '';
}

function removeItem(productId) {
    delete selectedItems[productId];
    updateItemsTable();
}

function updateItemsTable() {
    itemsTableBody.innerHTML = '';
    itemsContainer.innerHTML = '';
    let total = 0;
    
    Object.values(selectedItems).forEach((item, index) => {
        const itemTotal = item.hpp * item.qty;
        total += itemTotal;
        
        const row = `
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3 text-sm font-medium text-gray-900">${item.name}</td>
                <td class="px-4 py-3 text-sm text-gray-900">Rp ${formatNumber(item.hpp)}</td>
                <td class="px-4 py-3 text-sm text-gray-900">${item.qty}</td>
                <td class="px-4 py-3 text-sm text-gray-900">Rp ${formatNumber(itemTotal)}</td>
                <td class="px-4 py-3 text-sm">
                    <button type="button" onclick="removeItem(${item.id})" class="text-red-600 hover:text-red-700">Hapus</button>
                </td>
            </tr>
        `;
        itemsTableBody.insertAdjacentHTML('beforeend', row);
        
        // Add hidden inputs
        itemsContainer.insertAdjacentHTML('beforeend', `<input type="hidden" name="items[${index}][product_id]" value="${item.id}">`);
        itemsContainer.insertAdjacentHTML('beforeend', `<input type="hidden" name="items[${index}][qty]" value="${item.qty}">`);
        itemsContainer.insertAdjacentHTML('beforeend', `<input type="hidden" name="items[${index}][hpp]" value="${item.hpp}">`);
    });
    
    totalAmountSpan.textContent = formatNumber(total);
    
    if (Object.keys(selectedItems).length > 0) {
        selectedItemsSection.classList.remove('hidden');
        submitBtn.disabled = false;
    } else {
        selectedItemsSection.classList.add('hidden');
        submitBtn.disabled = true;
    }
}

function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}
</script>
@endsection
