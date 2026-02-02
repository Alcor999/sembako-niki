@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">{{ $supplier->nama_supplier }}</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Edit</a>
                <a href="{{ route('admin.suppliers.index') }}"
                    class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">Kembali</a>
            </div>
        </div>

        <!-- Supplier Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Supplier</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Kontak</dt>
                        <dd class="text-gray-900">{{ $supplier->kontak ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Email</dt>
                        <dd class="text-gray-900">{{ $supplier->email ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Alamat</dt>
                        <dd class="text-gray-900">{{ $supplier->alamat ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Kota</dt>
                        <dd class="text-gray-900">{{ $supplier->kota ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Rekening Bank</dt>
                        <dd class="text-gray-900 font-mono">{{ $supplier->bank_account ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Statistik</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Total Produk</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ $supplier->products->count() }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Total Purchase Orders</dt>
                        <dd class="text-2xl font-bold text-gray-900">{{ $supplier->purchases->count() }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Keterangan</dt>
                        <dd class="text-gray-900">{{ $supplier->keterangan ?? '-' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Products from this Supplier -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-900">Daftar Produk</h2>
                <button onclick="openAddProductModal()"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 font-medium text-sm">+ Tambah
                    Produk</button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">HPP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Min Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lead Time</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($supplier->products as $product)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $product->nama_produk }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp
                                    {{ number_format($product->pivot->hpp, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->pivot->min_order }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $product->pivot->delivery_days }} hari</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                    <div class="flex items-center justify-center gap-2">
                                        <button
                                            onclick="openEditHppModal({{ $product->id }}, '{{ $product->nama_produk }}', {{ $product->pivot->hpp }})"
                                            class="text-blue-600 hover:text-blue-700 font-medium">Edit</button>
                                        <form id="delete-supplier-product-{{ $product->id }}"
                                            action="{{ route('admin.suppliers.remove-product', [$supplier, $product]) }}"
                                            method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="showConfirmModal('delete-supplier-product-{{ $product->id }}', 'Hapus Produk', 'Apakah Anda yakin ingin menghapus produk {{ $product->nama_produk }} dari supplier ini?')"
                                                class="text-red-600 hover:text-red-700 font-medium">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada produk dari supplier ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent POs -->
        @if($supplier->purchases->count() > 0)
            <div class="mt-8 bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900">Purchase Orders Terakhir</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No PO</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($supplier->purchases->sortByDesc('created_at')->take(5) as $po)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $po->no_po }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $po->tanggal_po->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp
                                        {{ number_format($po->total, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if($po->status === 'draft') bg-gray-100 text-gray-800
                                            @elseif($po->status === 'ordered') bg-blue-100 text-blue-800
                                            @elseif($po->status === 'received') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800
                                            @endif">
                                            {{ ucfirst($po->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <!-- Add Product Modal -->
    <div id="addProductModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Produk ke Supplier</h3>
            <form id="addProductForm" action="{{ route('admin.suppliers.add-product', $supplier) }}" method="POST"
                class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Produk</label>
                    <select name="product_id" id="productSelect" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500">
                        <option value="">-- Pilih Produk --</option>
                        @php
                            $existingProductIds = $supplier->products->pluck('id')->toArray();
                        @endphp
                        @foreach($allProducts ?? [] as $product)
                            @if(!in_array($product->id, $existingProductIds))
                                <option value="{{ $product->id }}">{{ $product->nama_produk }}</option>
                            @endif
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Pilih dari produk yang belum ditambahkan</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">HPP (Rp)</label>
                    <input type="number" name="hpp" id="hppInput" required step="0.01" min="0"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500"
                        placeholder="0">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Min Order</label>
                    <input type="number" name="min_order" id="minOrderInput" required min="1"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500"
                        placeholder="1">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lead Time (hari)</label>
                    <input type="number" name="delivery_days" id="deliveryDaysInput" required min="1"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500"
                        placeholder="1">
                </div>

                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeAddProductModal()"
                        class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Tambah
                        Produk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit HPP Modal -->
    <div id="editHppModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <h3 class="text-lg font-bold text-gray-900 mb-4" id="modalTitle">Edit HPP</h3>
            <form id="editHppForm" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">HPP (Rp)</label>
                    <input type="number" id="hppInput" step="0.01" min="0" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-green-500 focus:border-green-500">
                </div>

                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="closeEditHppModal()"
                        class="px-4 py-2 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentSupplierId = {{ $supplier->id }};
        let currentProductId = null;

        // Add Product Modal Functions
        function openAddProductModal() {
            document.getElementById('addProductModal').classList.remove('hidden');
            document.getElementById('productSelect').focus();
        }

        function closeAddProductModal() {
            document.getElementById('addProductModal').classList.add('hidden');
        }

        // Edit HPP Modal Functions
        function openEditHppModal(productId, productName, hpp) {
            currentProductId = productId;
            document.getElementById('modalTitle').textContent = `Edit HPP - ${productName}`;
            document.getElementById('editHppModal').querySelector('#hppInput').value = hpp;
            document.getElementById('editHppModal').classList.remove('hidden');
            document.getElementById('editHppModal').querySelector('#hppInput').focus();
        }

        function closeEditHppModal() {
            document.getElementById('editHppModal').classList.add('hidden');
        }

        document.getElementById('editHppForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const hpp = document.getElementById('editHppModal').querySelector('#hppInput').value;

            if (!hpp || hpp <= 0) {
                alert('HPP harus lebih dari 0');
                return;
            }

            updateSupplierHpp(currentSupplierId, currentProductId, hpp);
        });

        function updateSupplierHpp(supplierId, productId, hpp) {
            fetch(`/admin/suppliers/${supplierId}/products/${productId}/update-hpp`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ hpp: hpp })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        closeEditHppModal();
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat update HPP');
                });
        }

        // Close modals when clicking outside
        document.getElementById('addProductModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeAddProductModal();
            }
        });

        document.getElementById('editHppModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeEditHppModal();
            }
        });
    </script>
@endsection