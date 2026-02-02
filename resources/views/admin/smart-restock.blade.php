@extends('layouts.app')

@section('title', 'Smart Restock Recommendations')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8 animate-fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                            <div class="p-3 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl shadow-lg">
                                <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                    </path>
                                </svg>
                            </div>
                            Smart Restock Recommendations
                        </h1>
                        <p class="text-gray-500 mt-2 ml-14">Rekomendasi cerdas berdasarkan analisis penjualan dan stok</p>
                    </div>
                    <a href="{{ route('admin.purchases.create') }}"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Buat PO Manual
                    </a>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Products -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.1s">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Total Produk</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $summary['total_products'] }}</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl shadow-lg">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Needs Restock -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.2s">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Perlu Restock</p>
                            <p class="text-3xl font-bold text-orange-600 mt-2">{{ $summary['needs_restock_count'] }}</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-orange-400 to-orange-600 rounded-2xl shadow-lg">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Critical -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.3s">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Critical</p>
                            <p class="text-3xl font-bold text-red-600 mt-2">{{ $summary['critical_count'] }}</p>
                            @if($summary['critical_count'] > 0)
                                <span class="inline-flex items-center mt-1 text-xs text-red-600">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-1 animate-pulse"></span>
                                    Segera restock!
                                </span>
                            @endif
                        </div>
                        <div
                            class="p-4 bg-gradient-to-br from-red-400 to-red-600 rounded-2xl shadow-lg {{ $summary['critical_count'] > 0 ? 'animate-pulse' : '' }}">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Estimated Cost -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover animate-fade-in"
                    style="animation-delay: 0.4s">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wide">Estimasi Biaya</p>
                            <p class="text-2xl font-bold text-green-600 mt-2">Rp
                                {{ number_format($summary['estimated_total_cost'], 0, ',', '.') }}</p>
                        </div>
                        <div class="p-4 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl shadow-lg">
                            <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Urgency Sections -->
            @if($critical->count() > 0)
                <div class="mb-8 animate-fade-in" style="animation-delay: 0.5s">
                    <div class="bg-gradient-to-r from-red-500 to-pink-600 rounded-t-2xl px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                </path>
                            </svg>
                            🚨 CRITICAL - Perlu Restock Segera
                        </h2>
                    </div>
                    <div class="bg-white rounded-b-2xl shadow-xl overflow-hidden border-x border-b border-red-100">
                        @include('admin.partials.restock-table', ['items' => $critical, 'type' => 'critical'])
                    </div>
                </div>
            @endif

            @if($high->count() > 0)
                <div class="mb-8 animate-fade-in" style="animation-delay: 0.6s">
                    <div class="bg-gradient-to-r from-orange-500 to-amber-500 rounded-t-2xl px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            ⚠️ HIGH - Stok Menipis
                        </h2>
                    </div>
                    <div class="bg-white rounded-b-2xl shadow-xl overflow-hidden border-x border-b border-orange-100">
                        @include('admin.partials.restock-table', ['items' => $high, 'type' => 'high'])
                    </div>
                </div>
            @endif

            @if($medium->count() > 0)
                <div class="mb-8 animate-fade-in" style="animation-delay: 0.7s">
                    <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-t-2xl px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            📋 MEDIUM - Perlu Perhatian
                        </h2>
                    </div>
                    <div class="bg-white rounded-b-2xl shadow-xl overflow-hidden border-x border-b border-yellow-100">
                        @include('admin.partials.restock-table', ['items' => $medium, 'type' => 'medium'])
                    </div>
                </div>
            @endif

            @if($low->count() > 0)
                <div class="mb-8 animate-fade-in" style="animation-delay: 0.8s">
                    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-t-2xl px-6 py-4">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            ✅ LOW/OK - Stok Aman
                        </h2>
                    </div>
                    <div class="bg-white rounded-b-2xl shadow-xl overflow-hidden border-x border-b border-blue-100">
                        @include('admin.partials.restock-table', ['items' => $low, 'type' => 'low'])
                    </div>
                </div>
            @endif

            @if($recommendations->count() === 0)
                <div class="bg-white rounded-2xl shadow-xl p-12 text-center animate-fade-in">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900">Tidak Ada Data Produk</h3>
                    <p class="text-gray-500 mt-2">Tambahkan produk terlebih dahulu untuk melihat rekomendasi restock.</p>
                </div>
            @endif
        </div>
    </div>
@endsection