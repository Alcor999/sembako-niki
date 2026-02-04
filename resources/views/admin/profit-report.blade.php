@extends('layouts.app')

@section('title', 'Laporan Keuntungan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Laporan Keuntungan & Margin</h1>
        <button onclick="printReport()" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold rounded-lg hover:from-red-600 hover:to-red-700 transition-all shadow-md hover:shadow-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Export PDF
        </button>
    </div>

    <!-- Printable Area -->
    <div id="print-area">
        <!-- Print Header (hidden on screen) -->
        <div class="print-header hidden print:block mb-6">
            <h1 class="text-2xl font-bold text-center">Toko Sembako Muria Mulya</h1>
            <h2 class="text-xl text-center mt-2">Laporan Keuntungan & Margin</h2>
            <p class="text-center text-gray-600 mt-1">Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
            <hr class="my-4 border-gray-300">
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 print:grid-cols-4">
            <div class="bg-white rounded-lg shadow p-6 print:shadow-none print:border print:border-gray-300">
                <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6 print:shadow-none print:border print:border-gray-300">
                <p class="text-sm font-medium text-gray-600">Total Biaya (HPP)</p>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($summary['total_cost'], 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6 print:shadow-none print:border print:border-gray-300">
                <p class="text-sm font-medium text-gray-600">Total Keuntungan</p>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($summary['total_profit'], 0, ',', '.') }}</p>
            </div>

            <div class="bg-white rounded-lg shadow p-6 print:shadow-none print:border print:border-gray-300">
                <p class="text-sm font-medium text-gray-600">Margin Keuntungan</p>
                <p class="text-2xl font-bold text-green-600">{{ $summary['profit_margin'] }}%</p>
            </div>
        </div>

        <!-- Products Profit Table -->
        <div class="bg-white rounded-lg shadow print:shadow-none">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">Keuntungan Per Produk</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga Jual</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">HPP</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Revenue</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Biaya</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Untung</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Margin</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($products as $product)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->nama_produk }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->kategori }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($product->hpp_modal, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $product->total_qty }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($product->total_hpp, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($product->total_profit > 0)
                                    <span class="text-green-600">Rp {{ number_format($product->total_profit, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-red-600">Rp {{ number_format($product->total_profit, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if($product->profit_margin > 0)
                                    <span class="text-green-600">{{ $product->profit_margin }}%</span>
                                @else
                                    <span class="text-red-600">{{ $product->profit_margin }}%</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Print Footer (hidden on screen) -->
        <div class="print-footer hidden print:block mt-8 pt-4 border-t border-gray-300">
            <p class="text-center text-sm text-gray-500">
                Laporan ini digenerate oleh sistem Toko Sembako Muria Mulya
            </p>
        </div>
    </div>
</div>

<style>
@media print {
    /* Hide non-printable elements */
    nav, footer, .no-print, button {
        display: none !important;
    }
    
    /* Show print elements */
    .print-header, .print-footer {
        display: block !important;
    }
    
    /* Reset background colors for print */
    body {
        background: white !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    /* Ensure table fits on page */
    table {
        font-size: 10px !important;
    }
    
    td, th {
        padding: 4px 8px !important;
    }
    
    /* Page settings */
    @page {
        size: landscape;
        margin: 1cm;
    }
    
    /* Remove shadows and borders for cleaner print */
    .shadow, .shadow-lg, .shadow-md {
        box-shadow: none !important;
    }
    
    /* Ensure colors print */
    .text-green-600 {
        color: #16a34a !important;
    }
    
    .text-red-600 {
        color: #dc2626 !important;
    }
}
</style>

<script>
function printReport() {
    window.print();
}
</script>
@endsection
