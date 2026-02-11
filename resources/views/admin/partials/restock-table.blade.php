<div class="overflow-x-auto">
    <table class="min-w-full">
        <thead>
            <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Produk</th>
                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Stok</th>
                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Avg/Hari</th>
                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Habis Dalam
                </th>
                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Reorder Point
                </th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Best Supplier
                </th>
                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Saran Order
                </th>
                <th class="px-6 py-4 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">Est. Biaya
                </th>
                <th class="px-6 py-4 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($items as $index => $item)
                <tr class="table-row-animate hover:bg-gray-50 transition-colors"
                    style="animation-delay: {{ $index * 0.03 }}s">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($item['product']->gambar_url)
                                <img src="{{ $item['product']->gambar_url }}" alt="{{ $item['product']->nama_produk }}"
                                    class="w-10 h-10 rounded-lg object-cover mr-3 shadow">
                            @else
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-gray-200 to-gray-300 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-900">{{ $item['product']->nama_produk }}</p>
                                <p class="text-xs text-gray-500">{{ $item['product']->kategori }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold
                            @if($item['urgency_score'] >= 9) bg-red-100 text-red-800
                            @elseif($item['urgency_score'] >= 7) bg-orange-100 text-orange-800
                            @elseif($item['urgency_score'] >= 5) bg-yellow-100 text-yellow-800
                            @else bg-green-100 text-green-800
                            @endif
                        ">
                            {{ $item['current_stock'] ?? $item['product']->stok }} {{ $item['product']->satuan }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="text-gray-900 font-medium">{{ $item['avg_daily_sales'] }}</span>
                        <span class="text-gray-500 text-xs">/hari</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($item['days_to_stockout'] !== null)
                            <div class="flex flex-col items-center">
                                <span class="font-bold 
                                        @if($item['days_to_stockout'] <= 3) text-red-600
                                        @elseif($item['days_to_stockout'] <= 7) text-orange-600
                                        @elseif($item['days_to_stockout'] <= 14) text-yellow-600
                                        @else text-green-600
                                        @endif
                                    ">
                                    {{ $item['days_to_stockout'] }} hari
                                </span>
                                @if($item['days_to_stockout'] <= 3)
                                    <span class="text-xs text-red-500 animate-pulse">⚠️ Kritis!</span>
                                @endif
                            </div>
                        @else
                            <span class="text-gray-400 text-sm">Tidak terjual</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="text-gray-900">{{ $item['reorder_point'] }} {{ $item['product']->satuan }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($item['best_supplier'])
                            <div class="flex flex-col">
                                <span class="font-semibold text-gray-900">{{ $item['best_supplier']->nama_supplier }}</span>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full">
                                        Rp {{ number_format($item['best_supplier']->pivot->hpp, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full">
                                        {{ $item['lead_time'] }} hari
                                    </span>
                                </div>
                            </div>
                        @else
                            <span class="text-gray-400 text-sm italic">Belum ada supplier</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($item['suggested_qty'] > 0)
                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-100 text-indigo-800 font-bold">
                                +{{ $item['suggested_qty'] }}
                            </span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        @if($item['estimated_cost'] > 0)
                            <span class="font-semibold text-gray-900">Rp
                                {{ number_format($item['estimated_cost'], 0, ',', '.') }}</span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($item['best_supplier'] && $item['suggested_qty'] > 0)
                            <form action="{{ route('admin.smart-restock.quick', $item['product']) }}" method="POST"
                                class="inline"
                                id="quick-po-{{ $type }}-{{ $index }}-{{ $item['product']->id }}">
                                @csrf
                                <input type="hidden" name="supplier_id" value="{{ $item['best_supplier']->id }}">
                                <input type="hidden" name="qty" value="{{ $item['suggested_qty'] }}">
                                <input type="hidden" name="hpp" value="{{ $item['best_supplier']->pivot->hpp }}">
                                <button type="button"
                                    class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-green-500 to-emerald-600 text-white text-xs font-semibold rounded-lg shadow hover:shadow-md hover:scale-105 transition-all duration-200"
                                    data-quick-po-trigger="true"
                                    data-form-id="quick-po-{{ $type }}-{{ $index }}-{{ $item['product']->id }}"
                                    data-product-name="{{ $item['product']->nama_produk }}"
                                    data-product-unit="{{ $item['product']->satuan }}"
                                    data-supplier-name="{{ $item['best_supplier']->nama_supplier }}"
                                    data-supplier-id="{{ $item['best_supplier']->id }}"
                                    data-qty="{{ $item['suggested_qty'] }}"
                                    data-hpp="{{ $item['best_supplier']->pivot->hpp }}">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Buat PO
                                </button>
                            </form>
                        @else
                            <span class="text-gray-300">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($items->isEmpty())
    <div class="p-8 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <p class="text-gray-500">Tidak ada produk dalam kategori ini</p>
    </div>
@endif
