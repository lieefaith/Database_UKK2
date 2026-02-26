@extends('layouts.dashboard')

@section('title', 'Laporan Keuangan - Pemilik')

@section('content')
    <div class="space-y-6">
        <!-- Header with Period Badge -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Laporan Keuangan</h1>
                <p class="mt-1 text-stone-600 text-sm">Analisis keuangan bisnis Apotekita</p>
            </div>
            <div class="flex items-center gap-3">
                <!-- Period Badge -->
                <div class="inline-flex items-center px-3 py-1.5 bg-stone-100 rounded-lg border border-stone-200">
                    <svg class="w-4 h-4 text-stone-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm font-medium text-stone-700">
                        {{ \Carbon\Carbon::parse($startDate)->format('d M') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                    </span>
                </div>
                <button onclick="window.print()" 
                        class="group inline-flex items-center px-4 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print
                </button>
            </div>
        </div>

        <!-- Date Filter Card - Compact Style -->
        <div class="bg-gradient-to-r from-stone-50 to-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition-colors">
            <form action="{{ route('pemilik.laporan-keuangan') }}" method="GET" class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm font-semibold text-stone-900">Filter Periode</h3>
                    <p class="text-xs text-stone-500 mt-0.5">Sesuaikan rentang waktu laporan</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-medium text-stone-600">Dari:</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" 
                               class="px-3 py-2 text-sm border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white">
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-medium text-stone-600">Sampai:</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" 
                               class="px-3 py-2 text-sm border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white">
                    </div>
                    <button type="submit" 
                            class="px-4 py-2 bg-stone-900 text-white text-sm font-medium rounded-lg hover:bg-stone-800 transition-colors">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>

        <!-- Financial Summary - Horizontal Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Revenue -->
            <div class="group relative bg-white rounded-2xl border border-stone-200 p-5 hover:border-green-300 hover:shadow-md transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-green-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pendapatan</span>
                    <div class="w-9 h-9 bg-green-50 rounded-lg flex items-center justify-center group-hover:bg-green-100 transition-colors">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-xl font-bold text-stone-900 group-hover:scale-105 transition-transform origin-left">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </p>
            </div>

            <!-- Expense -->
            <div class="group relative bg-white rounded-2xl border border-stone-200 p-5 hover:border-rose-300 hover:shadow-md transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-rose-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pengeluaran</span>
                    <div class="w-9 h-9 bg-rose-50 rounded-lg flex items-center justify-center group-hover:bg-rose-100 transition-colors">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-xl font-bold text-stone-900 group-hover:scale-105 transition-transform origin-left">
                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </p>
            </div>

            <!-- Net Profit -->
            <div class="group relative bg-white rounded-2xl border border-stone-200 p-5 hover:border-emerald-300 hover:shadow-md transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-emerald-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wide text-stone-500">Laba Bersih</span>
                    <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <p class="text-xl font-bold {{ $labaBersih >= 0 ? 'text-emerald-600' : 'text-rose-600' }} group-hover:scale-105 transition-transform origin-left">
                    Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </p>
                @if($totalPendapatan > 0)
                <p class="mt-1 text-xs text-stone-500">Margin: {{ number_format(($labaBersih / $totalPendapatan) * 100, 1) }}%</p>
                @endif
            </div>

            <!-- Total Transactions -->
            <div class="group relative bg-white rounded-2xl border border-stone-200 p-5 hover:border-indigo-300 hover:shadow-md transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-indigo-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold uppercase tracking-wide text-stone-500">Transaksi</span>
                    <div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <p class="text-xl font-bold text-stone-900 group-hover:scale-105 transition-transform origin-left">
                    {{ number_format($totalTransaksi) }}
                </p>
                <p class="mt-1 text-xs text-stone-500">Total transaksi</p>
            </div>
        </div>

        <!-- Charts Section - Side by Side with Accent Headers -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- Revenue vs Expense -->
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors">
                <div class="px-5 py-4 border-b border-stone-200 bg-gradient-to-r from-stone-50 to-white">
                    <h3 class="text-sm font-semibold text-stone-900">Pendapatan vs Pengeluaran</h3>
                </div>
                <div class="p-5 h-72">
                    <canvas id="revenueExpenseChart"></canvas>
                </div>
            </div>

            <!-- Monthly Profit -->
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors">
                <div class="px-5 py-4 border-b border-stone-200 bg-gradient-to-r from-stone-50 to-white">
                    <h3 class="text-sm font-semibold text-stone-900">Tren Laba Bulanan</h3>
                </div>
                <div class="p-5 h-72">
                    <canvas id="profitChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Transaction Table - Compact Style -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors">
            <div class="px-5 py-4 border-b border-stone-200 bg-gradient-to-r from-stone-50 to-white flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-stone-900">Detail Transaksi</h3>
                    <p class="text-xs text-stone-500 mt-0.5">Rincian berdasarkan periode</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">No. Ref</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Jenis</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Keterangan</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($transactions as $trx)
                        <tr class="group hover:bg-stone-50 transition-colors">
                            <td class="px-5 py-3 whitespace-nowrap text-sm text-stone-700">
                                {{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y') }}
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                <span class="text-sm font-mono text-stone-600 group-hover:text-stone-900 transition-colors">#{{ str_pad($trx->id, 6, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap">
                                @if($trx->type == 'Masuk')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-green-50 text-green-700 border border-green-200">Masuk</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">Keluar</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">
                                <span class="text-sm text-stone-700 group-hover:text-stone-900 transition-colors line-clamp-1">
                                    {{ $trx->keterangan }}
                                </span>
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap text-right">
                                <span class="text-sm font-semibold {{ $trx->type == 'Masuk' ? 'text-emerald-600' : 'text-rose-600' }} group-hover:scale-105 transition-transform inline-block">
                                    {{ $trx->type == 'Masuk' ? '+' : '-' }} Rp {{ number_format($trx->nominal, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <p class="text-stone-600">Tidak ada data transaksi pada periode ini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Ganti dengan ini -->
@if(method_exists($transactions, 'hasPages') && $transactions->hasPages())
    <div class="px-5 py-3 border-t border-stone-200 bg-stone-50">
        {{ $transactions->links() }}
    </div>
@endif
        </div>

        <!-- Insights Section - 3 Column Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Top Products -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-sm font-semibold text-stone-900">🏆 Obat Terlaris</h4>
                </div>
                <div class="space-y-3">
                    @forelse($topObat as $index => $obat)
                    <div class="flex items-center justify-between group">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 bg-stone-100 rounded-full flex items-center justify-center text-xs font-semibold text-stone-600 group-hover:bg-stone-900 group-hover:text-white transition-colors">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-sm text-stone-700 group-hover:text-stone-900 transition-colors line-clamp-1">
                                {{ $obat->nama_obat }}
                            </span>
                        </div>
                        <span class="text-sm font-semibold text-stone-900">{{ number_format($obat->total_qty) }}</span>
                    </div>
                    @empty
                    <p class="text-sm text-stone-500">Belum ada data penjualan.</p>
                    @endforelse
                </div>
            </div>

            <!-- Distributor Spending -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-sm font-semibold text-stone-900">📦 Pengeluaran Distributor</h4>
                </div>
                <div class="space-y-4">
                    @forelse($topDistributor as $dist)
                    @php
                        $percentage = $totalPengeluaran > 0 ? min(100, ($dist->total_bayar / $totalPengeluaran) * 100) : 0;
                    @endphp
                    <div class="group">
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="text-stone-700 group-hover:text-stone-900 transition-colors line-clamp-1">{{ $dist->nama_distributor }}</span>
                            <span class="font-semibold text-stone-900">{{ number_format($percentage, 0) }}%</span>
                        </div>
                        <div class="w-full bg-stone-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-rose-500 h-full rounded-full transition-all duration-500 group-hover:bg-rose-600" 
                                 style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="text-xs text-stone-500 mt-1">Rp {{ number_format($dist->total_bayar, 0, ',', '.') }}</div>
                    </div>
                    @empty
                    <p class="text-sm text-stone-500">Belum ada data pengeluaran.</p>
                    @endforelse
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition-colors">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-sm font-semibold text-stone-900">💳 Metode Pembayaran</h4>
                </div>
                <div class="space-y-4">
                    @forelse($metodePembayaran as $bayar)
                    @php
                        $percentage = $totalTrxCount > 0 ? min(100, ($bayar->total_trx / $totalTrxCount) * 100) : 0;
                    @endphp
                    <div class="group">
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="text-stone-700 group-hover:text-stone-900 transition-colors">{{ $bayar->metode_pembayaran }}</span>
                            <span class="font-semibold text-stone-900">{{ number_format($percentage, 0) }}%</span>
                        </div>
                        <div class="w-full bg-stone-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-indigo-500 h-full rounded-full transition-all duration-500 group-hover:bg-indigo-600" 
                                 style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="text-xs text-stone-500 mt-1">{{ $bayar->total_trx }} Transaksi</div>
                    </div>
                    @empty
                    <p class="text-sm text-stone-500">Belum ada data transaksi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Scripts - Minimalist Styling -->
    @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Global defaults
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = '#78716c';
        Chart.defaults.scale.grid.color = '#e7e5e4';

        const labels = @json($chartLabels ?? []);
        const incomeData = @json($incomeData ?? []);
        const expenseData = @json($expenseData ?? []);

        // Revenue vs Expense Chart
        const ctx1 = document.getElementById('revenueExpenseChart');
        if (ctx1) {
            new Chart(ctx1.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Pendapatan',
                            data: incomeData,
                            backgroundColor: '#16a34a',
                            borderRadius: 4,
                            barThickness: 18
                        },
                        {
                            label: 'Pengeluaran',
                            data: expenseData,
                            backgroundColor: '#e11d48',
                            borderRadius: 4,
                            barThickness: 18
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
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
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + (value/1000000) + 'jt';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Profit Chart
        const profitData = incomeData.map((inc, i) => inc - (expenseData[i] || 0));
        const ctx2 = document.getElementById('profitChart');
        
        if (ctx2) {
            const gradient = ctx2.getContext('2d').createLinearGradient(0, 0, 0, 288);
            gradient.addColorStop(0, 'rgba(16, 185, 129, 0.2)');
            gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

            new Chart(ctx2.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Laba Bersih',
                        data: profitData,
                        borderColor: '#10b981',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const v = context.parsed.y;
                                    return (v >= 0 ? '+ ' : '- ') + 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(v));
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + (value/1000000) + 'jt';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection