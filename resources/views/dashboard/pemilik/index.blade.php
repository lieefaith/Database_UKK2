@extends('layouts.dashboard')

@section('title', 'Dashboard Pemilik')

@section('content')
    <div class="space-y-6">
        <!-- Header with subtle bottom border -->
        <div class="flex justify-between items-center pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Dashboard Pemilik</h1>
                <p class="mt-1 text-stone-600 text-sm">Overview kinerja bisnis apotek</p>
            </div>
            <div class="text-sm text-stone-500 bg-stone-100 px-3 py-1.5 rounded-lg">
                {{ date('d M Y') }}
            </div>
        </div>

        <!-- Stats Cards with Interactive Hover -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Pendapatan Tahun Ini -->
            <div class="group bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-400 hover:shadow-lg transition-all duration-300 cursor-default">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pendapatan Tahun Ini</p>
                        <p class="mt-2 text-2xl font-bold text-stone-900 group-hover:scale-105 transition-transform duration-300 origin-left">
                            Rp {{ number_format($totalPendapatanTahunIni, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-stone-500">Jan - {{ date('M Y') }}</p>
                    </div>
                    <div class="w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-stone-900 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-stone-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Pengeluaran -->
            <div class="group bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-400 hover:shadow-lg transition-all duration-300 cursor-default">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Total Pengeluaran</p>
                        <p class="mt-2 text-2xl font-bold text-stone-900 group-hover:scale-105 transition-transform duration-300 origin-left">
                            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-stone-500">Tahun {{ date('Y') }}</p>
                    </div>
                    <div class="w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-stone-900 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-stone-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-stone-100">
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-500">Rata-rata/bulan</span>
                        <span class="font-medium text-stone-700 group-hover:text-stone-900 transition-colors">Rp {{ number_format($totalPengeluaran / 12, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Laba Bersih -->
            <div class="group bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-400 hover:shadow-lg transition-all duration-300 cursor-default">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Laba Bersih</p>
                        <p class="mt-2 text-2xl font-bold text-stone-900 group-hover:scale-105 transition-transform duration-300 origin-left">
                            Rp {{ number_format($labaBersih, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-stone-500">Tahun {{ date('Y') }}</p>
                    </div>
                    <div class="w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-stone-900 group-hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5 text-stone-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-stone-100">
                    <div class="flex justify-between text-xs">
                        <span class="text-stone-500">Margin Laba</span>
                        <span class="font-medium text-stone-700 group-hover:text-stone-900 transition-colors">
                            @if($totalPendapatanTahunIni > 0)
                                {{ round(($labaBersih / $totalPendapatanTahunIni) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section with Interactive Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- Pendapatan vs Pengeluaran -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-stone-900">Pendapatan vs Pengeluaran</h3>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="flex items-center gap-1.5 cursor-pointer group/legend">
                            <span class="w-3 h-3 bg-stone-900 rounded-sm group-hover/legend:scale-125 transition-transform"></span>
                            <span class="text-stone-600 group-hover/legend:text-stone-900 transition-colors">Pendapatan</span>
                        </span>
                        <span class="flex items-center gap-1.5 cursor-pointer group/legend">
                            <span class="w-3 h-3 bg-rose-500 rounded-sm group-hover/legend:scale-125 transition-transform"></span>
                            <span class="text-stone-600 group-hover/legend:text-stone-900 transition-colors">Pengeluaran</span>
                        </span>
                    </div>
                </div>
                <div class="h-64 relative">
                    <canvas id="financeChart"></canvas>
                </div>
            </div>

            <!-- Tren Bulanan -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-stone-900">Tren Laba Bulanan</h3>
                    <span class="text-xs text-stone-500 bg-stone-100 px-2 py-1 rounded-md">12 bulan terakhir</span>
                </div>
                <div class="h-64 relative">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Quick Actions with Hover Lift Effect -->
        <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition-colors">
            <h3 class="text-sm font-semibold text-stone-900 mb-4">Akses Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('pemilik.laporan-keuangan') }}" class="group flex flex-col items-center p-4 rounded-xl border border-stone-200 hover:border-stone-400 hover:bg-stone-50 hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div class="w-11 h-11 bg-stone-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-stone-900 transition-colors duration-300">
                        <svg class="w-5 h-5 text-stone-700 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <p class="text-xs font-medium text-stone-700 text-center group-hover:text-stone-900 transition-colors">Laporan Keuangan</p>
                </a>

                <a href="{{ route('pemilik.user.index') }}" class="group flex flex-col items-center p-4 rounded-xl border border-stone-200 hover:border-stone-400 hover:bg-stone-50 hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div class="w-11 h-11 bg-stone-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-stone-900 transition-colors duration-300">
                        <svg class="w-5 h-5 text-stone-700 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <p class="text-xs font-medium text-stone-700 text-center group-hover:text-stone-900 transition-colors">Manajemen Staff</p>
                </a>

                <a href="{{ route('pengaturan.index') }}" class="group flex flex-col items-center p-4 rounded-xl border border-stone-200 hover:border-stone-400 hover:bg-stone-50 hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div class="w-11 h-11 bg-stone-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-stone-900 transition-colors duration-300">
                        <svg class="w-5 h-5 text-stone-700 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <p class="text-xs font-medium text-stone-700 text-center group-hover:text-stone-900 transition-colors">Pengaturan</p>
                </a>

                <a href="{{ route('products.index') }}" class="group flex flex-col items-center p-4 rounded-xl border border-stone-200 hover:border-stone-400 hover:bg-stone-50 hover:-translate-y-1 hover:shadow-lg transition-all duration-300">
                    <div class="w-11 h-11 bg-stone-100 rounded-lg flex items-center justify-center mb-3 group-hover:bg-stone-900 transition-colors duration-300">
                        <svg class="w-5 h-5 text-stone-700 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <p class="text-xs font-medium text-stone-700 text-center group-hover:text-stone-900 transition-colors">Kelola Produk</p>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const incomeData = @json($chartData['income']);
        const expenseData = @json($chartData['expense']);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // Global Chart Defaults - Minimalist Style
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = '#78716c'; // stone-500
        Chart.defaults.scale.grid.color = '#e7e5e4'; // stone-200
        Chart.defaults.plugins.legend.labels.color = '#78716c';

        // Finance Chart (Bar) - Interactive
        const ctxFinance = document.getElementById('financeChart').getContext('2d');
        new Chart(ctxFinance, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Pendapatan',
                        data: incomeData,
                        backgroundColor: '#1c1917', // stone-900
                        borderRadius: 4,
                        barThickness: 20,
                        hoverBackgroundColor: '#44403c', // stone-700
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        backgroundColor: '#f43f5e', // rose-500
                        borderRadius: 4,
                        barThickness: 20,
                        hoverBackgroundColor: '#e11d48', // rose-600
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1c1917',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        ticks: {
                            callback: function(value) { return 'Rp ' + (value / 1000000) + 'jt'; },
                            stepSize: 5000000
                        }
                    },
                    x: {
                        border: { display: false },
                        grid: { display: false }
                    }
                },
                onHover: (event, chartElement) => {
                    event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
                }
            }
        });

        // Trend Chart (Line) - Interactive with Gradient
        const profitData = incomeData.map((income, index) => income - expenseData[index]);
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        
        const gradient = ctxTrend.createLinearGradient(0, 0, 0, 256);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.15)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Laba Bersih',
                    data: profitData,
                    borderColor: '#10b981', // emerald-500
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 2,
                    pointHoverBackgroundColor: '#10b981',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1c1917',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const value = context.parsed.y;
                                const prefix = value >= 0 ? '+ ' : '- ';
                                return prefix + 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(value));
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        ticks: {
                            callback: function(value) { return 'Rp ' + (value / 1000000) + 'jt'; }
                        }
                    },
                    x: {
                        border: { display: false },
                        grid: { display: false }
                    }
                },
                onHover: (event, chartElement) => {
                    event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
                }
            }
        });
    });
</script>
@endpush