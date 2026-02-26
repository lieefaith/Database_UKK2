@extends('layouts.dashboard')

@section('title', 'Dashboard Karyawan')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Dashboard Karyawan</h1>
                <p class="mt-1 text-stone-600 text-sm">Manajemen pengiriman dan pelanggan Apotekita</p>
            </div>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-stone-600">Tanggal:</span>
                <span class="font-medium text-stone-900 bg-stone-100 px-3 py-1.5 rounded-lg">{{ date('d M Y') }}</span>
            </div>
        </div>

        <!-- Stats Grid - Interactive Cards -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <!-- Pengiriman Hari Ini -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-400 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between mb-2">
                    <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Pengiriman Hari Ini</div>
                    <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center group-hover:bg-stone-200 transition-colors">
                        <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-stone-900 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $stats['pengiriman_hari_ini'] ?? 0 }}
                </div>
            </div>

            <!-- Sedang Dikirim -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-blue-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between mb-2">
                    <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Sedang Dikirim</div>
                    <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-blue-600 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $stats['pengiriman_sedang_dikirim'] ?? 0 }}
                </div>
            </div>

            <!-- Tiba di Tujuan -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-emerald-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between mb-2">
                    <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Selesai</div>
                    <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-emerald-600 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $stats['pengiriman_selesai'] ?? 0 }}
                </div>
            </div>

            <!-- Total Pelanggan -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-purple-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="flex items-center justify-between mb-2">
                    <div class="text-xs font-semibold uppercase tracking-wide text-stone-500">Total Pelanggan</div>
                    <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13 0a4 4 0 010 5.197m-8-9a4 4 0 110-8 4 4 0 010 8z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold text-purple-600 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $stats['total_pelanggan'] ?? 0 }}
                </div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Pengiriman Hari Ini -->
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
                <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-stone-900">Pengiriman Hari Ini</h3>
                            <p class="text-xs text-stone-500 mt-0.5">Jadwal pengiriman {{ date('d M Y') }}</p>
                        </div>
                        <span class="text-xs font-medium text-stone-600 bg-stone-200 px-2.5 py-1 rounded-md">
                            {{ $todayDeliveries->count() }} pengiriman
                        </span>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-stone-200">
                        <thead class="bg-stone-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">No. Invoice</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Pelanggan</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200">
                            @forelse($todayDeliveries as $delivery)
                            <tr class="group hover:bg-stone-50 transition-colors duration-150">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-mono font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                        {{ $delivery->no_invoice }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-stone-900">{{ $delivery->penjualan->pelanggan->nama_pelanggan ?? 'Guest' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($delivery->status_kirim == 'Tiba di Tujuan')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span>Tiba di Tujuan
                                        </span>
                                    @elseif($delivery->status_kirim == 'Sedang dikirim')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-2"></span>Sedang Dikirim
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-stone-100 text-stone-700 border border-stone-200">
                                            {{ $delivery->status_kirim }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('karyawan.pengiriman.edit', $delivery) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-stone-700 bg-stone-100 rounded-lg hover:bg-blue-100 hover:text-blue-700 transition-colors">
                                        Update
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <p class="text-stone-900 font-medium">Tidak ada pengiriman hari ini</p>
                                    <p class="text-stone-500 text-sm mt-1">Semua pengiriman telah selesai</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Status Pengiriman -->
            <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
                <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                    <h3 class="text-sm font-semibold text-stone-900">Status Pengiriman</h3>
                    <p class="text-xs text-stone-500 mt-0.5">Distribusi status pengiriman</p>
                </div>
                <div class="p-6">
                    @forelse($deliveryStatus as $status)
                    @php
                        $totalDeliveries = $deliveryStatus->sum('total');
                        $percentage = $totalDeliveries > 0 ? ($status->total / $totalDeliveries) * 100 : 0;
                        
                        $statusColors = [
                            'Tiba di Tujuan' => ['bg' => 'bg-emerald-500', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200'],
                            'Sedang dikirim' => ['bg' => 'bg-blue-500', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
                        ];
                        $colors = $statusColors[$status->status_kirim] ?? ['bg' => 'bg-stone-500', 'text' => 'text-stone-700', 'border' => 'border-stone-200'];
                    @endphp
                    <div class="mb-5 last:mb-0">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="font-medium text-stone-700">
                                @if($status->status_kirim == 'Sedang dikirim')
                                    Sedang Dikirim
                                @elseif($status->status_kirim == 'Tiba di Tujuan')
                                    Tiba di Tujuan
                                @else
                                    {{ $status->status_kirim }}
                                @endif
                            </span>
                            <span class="font-semibold text-stone-900">{{ $status->total }}</span>
                        </div>
                        <div class="w-full bg-stone-100 rounded-full h-2 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $colors['bg'] }}" 
                                 style="width: {{ $percentage }}%"></div>
                        </div>
                        <p class="text-xs text-stone-500 mt-1">{{ number_format($percentage, 1) }}% dari total</p>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <p class="text-stone-900 font-medium">Belum ada data pengiriman</p>
                        <p class="text-stone-500 text-sm mt-1">Data akan muncul setelah ada pengiriman</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Pelanggan Terbaru -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-stone-900">Pelanggan Terbaru</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Pelanggan yang baru mendaftar</p>
                    </div>
                    <span class="text-xs font-medium text-stone-600 bg-stone-200 px-2.5 py-1 rounded-md">
                        {{ $recentCustomers->count() }} pelanggan
                    </span>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Telepon</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Bergabung</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($recentCustomers as $customer)
                        <tr class="group hover:bg-stone-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-stone-200 rounded-full flex items-center justify-center flex-shrink-0 group-hover:bg-stone-300 transition-colors">
                                        <span class="text-sm font-semibold text-stone-700">
                                            {{ strtoupper(substr($customer->nama_pelanggan ?? 'P', 0, 1)) }}
                                        </span>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                            {{ $customer->nama_pelanggan }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-600">{{ $customer->email }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-600">{{ $customer->no_telp ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-stone-500">{{ $customer->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($customer->penjualan_count > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $customer->penjualan_count }} transaksi
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-stone-100 text-stone-700 border border-stone-200">
                                        Belum transaksi
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13 0a4 4 0 010 5.197m-8-9a4 4 0 110-8 4 4 0 010 8z" />
                                    </svg>
                                </div>
                                <p class="text-stone-900 font-medium">Belum ada pelanggan</p>
                                <p class="text-stone-500 text-sm mt-1">Pelanggan akan muncul setelah ada pendaftaran</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection