@extends('layouts.dashboard')

@section('title', 'Dashboard Kasir')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Dashboard Kasir</h1>
                <p class="mt-1 text-stone-600 text-sm">Overview transaksi harian Apotekita</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('kasir.pos.index') }}"
                    class="group inline-flex items-center px-4 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    POS
                </a>
                <a href="{{ route('kasir.transaksi.index') }}"
                    class="group inline-flex items-center px-4 py-2.5 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 hover:text-stone-900 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Riwayat
                </a>
            </div>
        </div>

        <!-- Stats Grid - Interactive Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Transaksi Hari Ini -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-blue-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Transaksi Hari Ini</div>
                        <div class="text-2xl font-bold text-stone-900 mt-1 group-hover:scale-105 transition-transform origin-left duration-300">
                            {{ $stats['transaksi_hari_ini'] ?? 0 }}
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pendapatan Hari Ini -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-emerald-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pendapatan Hari Ini</div>
                        <div class="text-2xl font-bold text-emerald-600 mt-1 group-hover:scale-105 transition-transform origin-left duration-300">
                            Rp {{ number_format($stats['pendapatan_hari_ini'] ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-amber-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pending</div>
                        <div class="text-2xl font-bold text-amber-600 mt-1 group-hover:scale-105 transition-transform origin-left duration-300">
                            {{ $stats['transaksi_pending'] ?? 0 }}
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center group-hover:bg-amber-100 transition-colors">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Sukses -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-emerald-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Sukses</div>
                        <div class="text-2xl font-bold text-emerald-600 mt-1 group-hover:scale-105 transition-transform origin-left duration-300">
                            {{ $stats['transaksi_sukses'] ?? 0 }}
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Transaksi Hari Ini -->
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
                <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900">Transaksi Hari Ini</h3>
                            <p class="text-xs text-stone-500 mt-0.5">Transaksi terbaru {{ date('d M Y') }}</p>
                        </div>
                        <span class="text-xs font-medium text-stone-600 bg-stone-200 px-2.5 py-1 rounded-md">
                            {{ $todayTransactions->count() }} transaksi
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200">
                        <thead class="bg-stone-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">No. Invoice</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Metode</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Total</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @forelse($todayTransactions as $transaction)
                            <tr class="group hover:bg-stone-50 transition-colors duration-150">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-mono font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                        INV-{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-stone-600">{{ $transaction->metodeBayar->metode_pembayaran ?? 'Tunai' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-semibold text-emerald-600">
                                        Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($transaction->status_order == 'Selesai')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span>Selesai
                                        </span>
                                    @elseif($transaction->status_order == 'Menunggu Konfirmasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2"></span>Menunggu
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-stone-100 text-stone-700 border border-stone-200">
                                            {{ $transaction->status_order }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                    </div>
                                    <p class="text-stone-900 font-medium">Belum ada transaksi hari ini</p>
                                    <p class="text-stone-500 text-sm mt-1">Transaksi akan muncul setelah ada pembayaran</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($todayTransactions->count() > 0)
                <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                    <a href="{{ route('kasir.transaksi.index') }}" class="text-sm font-medium text-stone-700 hover:text-stone-900 transition-colors inline-flex items-center">
                        Lihat semua transaksi
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                @endif
            </div>

            <!-- Metode Pembayaran -->
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
                <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                    <h3 class="text-sm font-semibold text-stone-900">Metode Pembayaran</h3>
                    <p class="text-xs text-stone-500 mt-0.5">Distribusi berdasarkan metode</p>
                </div>
                <div class="p-6">
                    @forelse($paymentMethods as $method)
                    @php
                        $percentage = ($method->total_transaksi / max($paymentMethods->sum('total_transaksi'), 1)) * 100;
                    @endphp
                    <div class="mb-5 last:mb-0">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-medium text-stone-700">{{ $method->metode_pembayaran }}</span>
                            <span class="font-semibold text-stone-900">{{ $method->total_transaksi }} transaksi</span>
                        </div>
                        <div class="w-full bg-stone-100 rounded-full h-2 overflow-hidden">
                            <div class="h-full rounded-full bg-blue-500 transition-all duration-500" 
                                 style="width: {{ $percentage }}%"></div>
                        </div>
                        <p class="text-xs text-stone-500 mt-1">Rp {{ number_format($method->total_pendapatan, 0, ',', '.') }}</p>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <p class="text-stone-900 font-medium">Belum ada data pembayaran</p>
                        <p class="text-stone-500 text-sm mt-1">Data akan muncul setelah ada transaksi</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Pembayaran Pending -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">Pembayaran Pending</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Transaksi yang menunggu konfirmasi</p>
                    </div>
                    <span class="text-xs font-medium text-stone-600 bg-stone-200 px-2.5 py-1 rounded-md">
                        {{ $pendingPayments->count() }} pending
                    </span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Invoice</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Pelanggan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Total</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($pendingPayments as $payment)
                        <tr class="group hover:bg-stone-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <span class="text-sm font-mono font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                    INV-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-900">{{ $payment->pelanggan->nama_pelanggan ?? 'Guest' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-amber-600">
                                    Rp {{ number_format($payment->total_bayar, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-500">{{ $payment->created_at->diffForHumans() }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <p class="text-stone-900 font-medium">Tidak ada pembayaran pending</p>
                                <p class="text-stone-500 text-sm mt-1">Semua pembayaran telah dikonfirmasi</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection