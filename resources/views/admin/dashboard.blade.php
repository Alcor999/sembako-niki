@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-4xl font-bold text-gray-900">Dashboard Admin</h1>
                <p class="text-gray-600 mt-2">Selamat datang di panel administrator Sembako Muria Mulya</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.1s">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">Total Produk</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_products'] }}</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.products') }}"
                            class="text-blue-600 hover:text-blue-700 text-sm font-semibold">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.2s">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">Total Transaksi</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_transactions'] }}</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-lg">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.transactions') }}"
                            class="text-green-600 hover:text-green-700 text-sm font-semibold">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.3s">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">Total Revenue</p>
                            <p class="text-2xl font-bold text-green-600">Rp
                                {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl shadow-lg">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-sm text-gray-500">Pendapatan total</span>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.4s">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">Pending</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_transactions'] }}</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-red-500 to-pink-500 rounded-2xl shadow-lg">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        @if($stats['pending_transactions'] > 0)
                            <span class="inline-flex items-center text-sm text-red-600 font-semibold">
                                <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span>
                                Perlu perhatian
                            </span>
                        @else
                            <span class="text-sm text-green-600 font-semibold">Semua clear!</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Menu Cepat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <a href="{{ route('admin.products') }}"
                        class="bg-white rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">Kelola
                            Produk</h3>
                        <p class="text-gray-600 text-sm mt-1">Tambah, edit, atau hapus produk</p>
                    </a>

                    <a href="{{ route('admin.transactions') }}"
                        class="bg-white rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-green-100 rounded-lg group-hover:bg-green-200 transition-colors">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-green-600 transition-colors">Kelola
                            Transaksi</h3>
                        <p class="text-gray-600 text-sm mt-1">Lihat dan kelola pesanan pelanggan</p>
                    </a>

                    <a href="{{ route('admin.reports') }}"
                        class="bg-white rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-colors">
                                <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-purple-600 transition-colors">
                            Laporan</h3>
                        <p class="text-gray-600 text-sm mt-1">Lihat laporan penjualan dan statistik</p>
                    </a>

                    <a href="{{ route('admin.profit-report') }}"
                        class="bg-white rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-orange-100 rounded-lg group-hover:bg-orange-200 transition-colors">
                                <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-orange-600 transition-colors">
                            Laporan Keuntungan</h3>
                        <p class="text-gray-600 text-sm mt-1">Analisis profit margin per produk</p>
                    </a>

                    <a href="{{ route('admin.suppliers.index') }}"
                        class="bg-white rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-indigo-100 rounded-lg group-hover:bg-indigo-200 transition-colors">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-2a6 6 0 0112 0v2zm0 0h6v-2a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors">Kelola
                            Supplier</h3>
                        <p class="text-gray-600 text-sm mt-1">Manajemen supplier dan harga</p>
                    </a>

                    <a href="{{ route('admin.purchases.index') }}"
                        class="bg-white rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-teal-100 rounded-lg group-hover:bg-teal-200 transition-colors">
                                <svg class="h-6 w-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9h6m-6 4h6">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-teal-600 transition-colors">Purchase
                            Order</h3>
                        <p class="text-gray-600 text-sm mt-1">Buat, kelola, dan terima PO</p>
                    </a>



                    <a href="{{ route('admin.prediksi-stok') }}"
                        class="bg-white rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-cyan-100 rounded-lg group-hover:bg-cyan-200 transition-colors">
                                <svg class="h-6 w-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-cyan-600 transition-colors">Prediksi
                            Stok</h3>
                        <p class="text-gray-600 text-sm mt-1">Estimasi habis dan stok minimum</p>
                    </a>

                    <a href="{{ route('admin.smart-restock') }}"
                        class="bg-gradient-to-br from-amber-50 to-yellow-50 border-2 border-amber-200 rounded-xl shadow-sm hover:shadow-lg hover:scale-105 transition-all p-6 group relative overflow-hidden">
                        <div class="absolute top-2 right-2">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-500 text-white animate-pulse">
                                NEW
                            </span>
                        </div>
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-amber-100 rounded-lg group-hover:bg-amber-200 transition-colors">
                                <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 group-hover:text-amber-600 transition-colors">Smart
                            Restock</h3>
                        <p class="text-gray-600 text-sm mt-1">Rekomendasi restock cerdas</p>
                    </a>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-12">
                <!-- Revenue Chart -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Revenue (30 Hari Terakhir)</h2>
                    <div style="position: relative; height: 320px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Top Products Chart -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Top 5 Produk Terlaris</h2>
                    <div style="position: relative; height: 320px;">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-xl shadow-sm">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900">Transaksi Terbaru</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kode</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_transactions as $transaction)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $transaction->kode_transaksi }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->user->name }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">Rp
                                        {{ number_format($transaction->total_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        @if($transaction->status_pembayaran == 'paid')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                                                Lunas
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                                <span class="w-2 h-2 bg-yellow-600 rounded-full mr-2"></span>
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $transaction->created_at->format('d M Y H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada transaksi terbaru
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: @json($revenue_dates),
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: @json($revenue_amounts),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.05)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    },
                    filler: {
                        propagate: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Top Products Chart
        const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
        const topProductsChart = new Chart(topProductsCtx, {
            type: 'bar',
            data: {
                labels: @json($top_products->map(fn($p) => $p->nama_produk)->toArray()),
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: @json($top_products->map(fn($p) => $p->total_sold)->toArray()),
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(249, 115, 22, 0.8)',
                        'rgba(239, 68, 68, 0.8)',
                        'rgba(168, 85, 247, 0.8)'
                    ],
                    borderColor: [
                        '#3b82f6',
                        '#22c55e',
                        '#f97316',
                        '#ef4444',
                        '#a855f7'
                    ],
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            stepSize: 1
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endsection
