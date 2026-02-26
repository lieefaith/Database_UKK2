@extends('layouts.dashboard')

@section('title', 'Riwayat Transaksi - Kasir')

@section('content')
<div class="space-y-6">
    <!-- Header dengan Aksi Cepat -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Riwayat Transaksi</h1>
            </div>
            <p class="mt-1 text-stone-500 text-sm">{{ date('l, d F Y') }}</p>
        </div>
        
        <div class="flex items-center gap-3">
            <!-- Date Picker Cepat -->
            <div class="relative">
                <input type="text" 
                       id="dateRange" 
                       placeholder="Pilih Tanggal" 
                       class="pl-9 pr-4 py-2 border border-stone-200 rounded-xl text-sm focus:ring-2 focus:ring-stone-500 focus:border-stone-500 bg-white w-40 sm:w-48"
                       readonly>
                <svg class="absolute left-3 top-2.5 h-4 w-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            
            <a href="{{ route('kasir.pos.index') }}" 
               class="group inline-flex items-center px-4 py-2 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-all duration-200 shadow-sm">
                <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                POS Baru
            </a>
        </div>
    </div>

    <!-- Summary Stats - Minimalist Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Total Transaksi -->
        <div class="group bg-white rounded-xl border border-stone-200 p-5 hover:border-stone-400 hover:shadow-md transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-stone-400">Total Transaksi</p>
                    <p class="text-2xl font-semibold text-stone-800 mt-1 group-hover:scale-105 transition-transform origin-left">{{ $jumlahTransaksi }}</p>
                    <p class="text-xs text-stone-500 mt-2 flex items-center">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>
                        {{ date('d M Y') }}
                    </p>
                </div>
                <div class="w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center group-hover:bg-stone-200 transition-colors">
                    <svg class="w-5 h-5 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pendapatan -->
        <div class="group bg-white rounded-xl border border-stone-200 p-5 hover:border-emerald-400 hover:shadow-md transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-stone-400">Pendapatan</p>
                    <p class="text-2xl font-semibold text-emerald-600 mt-1 group-hover:scale-105 transition-transform origin-left">
                        Rp {{ number_format($totalHarian, 0, ',', '.') }}
                    </p>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-xs text-stone-500 flex items-center">
                            <svg class="w-3 h-3 mr-1 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            +12% dari kemarin
                        </span>
                    </div>
                </div>
                <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Rata-rata -->
        <div class="group bg-white rounded-xl border border-stone-200 p-5 hover:border-purple-400 hover:shadow-md transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-stone-400">Rata-rata per Transaksi</p>
                    <p class="text-2xl font-semibold text-purple-600 mt-1 group-hover:scale-105 transition-transform origin-left">
                        @if($jumlahTransaksi > 0)
                            Rp {{ number_format($totalHarian / $jumlahTransaksi, 0, ',', '.') }}
                        @else
                            Rp 0
                        @endif
                    </p>
                    <p class="text-xs text-stone-500 mt-2">
                        Dari {{ $jumlahTransaksi }} transaksi
                    </p>
                </div>
                <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center group-hover:bg-purple-100 transition-colors">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search - Minimalist -->
    <div class="bg-white rounded-xl border border-stone-200 p-4">
        <form method="GET" action="{{ route('kasir.transaksi.index') }}" class="flex flex-col lg:flex-row lg:items-center gap-4">
            <!-- Search -->
            <div class="flex-1 relative">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari invoice atau nama pelanggan..." 
                       class="w-full pl-10 pr-4 py-2.5 border border-stone-200 rounded-xl text-sm focus:ring-2 focus:ring-stone-500 focus:border-stone-500 bg-white">
                <svg class="absolute left-3 top-3 h-4 w-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- Status Filter -->
                <select name="status" class="border border-stone-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-stone-500 bg-white">
                    <option value="">Semua Status</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                
                <!-- Action Buttons -->
                <button type="submit" class="px-5 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-all">
                    Terapkan
                </button>
                
                @if(request('search') || request('status'))
                <a href="{{ route('kasir.transaksi.index') }}" class="p-2.5 border border-stone-200 rounded-xl text-stone-600 hover:bg-stone-50 transition-all" title="Reset Filter">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Transactions Table - Interactive -->
    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Invoice & Pelanggan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Metode Bayar</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse($transaksi as $item)
                    <tr class="group hover:bg-stone-50/80 transition-colors cursor-pointer" onclick="window.location='{{ route('kasir.transaksi.show', $item) }}'">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-stone-200 transition-colors">
                                    <span class="text-xs font-semibold text-stone-600">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-stone-900">INV-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</div>
                                    @if($item->pelanggan)
                                    <div class="text-xs text-stone-500">{{ $item->pelanggan->nama_pelanggan }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-stone-900">{{ $item->tgl_penjualan->format('d M Y') }}</div>
                            <div class="text-xs text-stone-400">{{ $item->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 bg-stone-100 rounded-full flex items-center justify-center">
                                    @if($item->metodeBayar && $item->metodeBayar->metode_pembayaran == 'Tunai')
                                        <svg class="w-3 h-3 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    @else
                                        <svg class="w-3 h-3 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                    @endif
                                </div>
                                <span class="text-sm text-stone-600">{{ $item->metodeBayar->metode_pembayaran ?? 'Tunai' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-emerald-600">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->status_order == 'Selesai')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>
                                    Selesai
                                </span>
                            @elseif($item->status_order == 'Menunggu Konfirmasi')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-1.5"></span>
                                    Menunggu
                                </span>
                            @elseif(str_contains($item->status_order, 'Dibatalkan'))
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                    <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span>
                                    Dibatalkan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-stone-100 text-stone-700 border border-stone-200">
                                    {{ $item->status_order }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2" onclick="event.stopPropagation()">
                                <!-- Detail -->
                                <a href="{{ route('kasir.transaksi.show', $item) }}" 
                                   class="p-2 text-stone-400 hover:text-stone-600 hover:bg-stone-100 rounded-lg transition-all"
                                   title="Detail Transaksi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                
                                <!-- Cetak Struk -->
                                <a href="{{ route('kasir.pos.print', $item->id) }}" 
                                   class="p-2 text-stone-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all"
                                   title="Cetak Struk">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                    </svg>
                                </a>
                                
                                @if($item->status_order == 'Menunggu Konfirmasi' && optional($item->jenisPengiriman)->nama_ekspedisi == 'Ambil di Toko')
                                <!-- Konfirmasi Ambil -->
                                <form action="{{ route('kasir.transaksi.complete', $item) }}" method="POST" class="inline" onsubmit="event.stopPropagation(); return confirm('Konfirmasi pengambilan pesanan?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" 
                                            class="p-2 text-stone-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all"
                                            title="Konfirmasi Pengambilan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <p class="text-stone-600 font-medium">Belum ada transaksi</p>
                            <p class="text-stone-400 text-sm mt-1">Mulai transaksi baru di menu POS</p>
                            <a href="{{ route('kasir.pos.index') }}" class="inline-flex items-center mt-4 px-4 py-2 bg-stone-900 text-white text-sm rounded-xl hover:bg-stone-800">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Buat Transaksi Baru
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination - Minimalist -->
        @if($transaksi->hasPages())
        <div class="px-6 py-4 border-t border-stone-200 bg-stone-50/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-stone-600">
                    Menampilkan <span class="font-medium">{{ $transaksi->firstItem() }}</span> 
                    sampai <span class="font-medium">{{ $transaksi->lastItem() }}</span> 
                    dari <span class="font-medium">{{ $transaksi->total() }}</span> transaksi
                </div>
                
                <div class="flex items-center space-x-2">
                    @if($transaksi->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center border border-stone-200 rounded-lg text-stone-400 bg-stone-50 cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $transaksi->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center border border-stone-200 rounded-lg text-stone-600 hover:bg-stone-100 hover:border-stone-300 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    @endif

                    <div class="flex items-center space-x-1">
                        @foreach(range(1, $transaksi->lastPage()) as $page)
                            @if($page == $transaksi->currentPage())
                                <span class="w-9 h-9 flex items-center justify-center bg-stone-900 text-white text-sm rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $transaksi->url($page) }}" class="w-9 h-9 flex items-center justify-center border border-stone-200 rounded-lg text-sm text-stone-600 hover:bg-stone-100 hover:border-stone-300 transition-all">{{ $page }}</a>
                            @endif
                        @endforeach
                    </div>

                    @if($transaksi->hasMorePages())
                        <a href="{{ $transaksi->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center border border-stone-200 rounded-lg text-stone-600 hover:bg-stone-100 hover:border-stone-300 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <span class="w-9 h-9 flex items-center justify-center border border-stone-200 rounded-lg text-stone-400 bg-stone-50 cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Simple Date Range Picker Script -->
<script>
    // Simulasi date picker - bisa diganti dengan library seperti flatpickr
    document.getElementById('dateRange').addEventListener('click', function() {
        alert('Fitur filter tanggal akan segera hadir!');
    });
</script>

<!-- Optional: Add flatpickr for better date picking -->
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // Initialize flatpickr if you want to use it
    flatpickr("#dateRange", {
        mode: "range",
        dateFormat: "d M Y",
        defaultDate: ["{{ now()->startOfDay()->format('Y-m-d') }}", "{{ now()->format('Y-m-d') }}"],
        onChange: function(selectedDates, dateStr, instance) {
            // Redirect with date filter
            window.location.href = "{{ route('kasir.transaksi.index') }}?start_date=" + selectedDates[0] + "&end_date=" + selectedDates[1];
        }
    });
</script>
@endpush
@endsection