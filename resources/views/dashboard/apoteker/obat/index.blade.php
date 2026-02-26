@extends('layouts.dashboard')

@section('title', 'Manajemen Obat - Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Manajemen Obat</h1>
                <p class="mt-1 text-stone-600 text-sm">Kelola stok dan data obat Apotekita</p>
            </div>
            <a href="{{ route('apoteker.obat.create') }}"
                class="group inline-flex items-center px-4 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-4 h-4 mr-2 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Obat
            </a>
        </div>

        <!-- Stats Grid - Interactive Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Total Obat -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-stone-400 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1">Total Obat</div>
                <div class="text-2xl font-bold text-stone-900 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $totalObat }}
                </div>
            </div>

            <!-- Stok Rendah -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-amber-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1">Stok Rendah</div>
                <div class="text-2xl font-bold text-amber-600 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $obatHampirHabis }}
                </div>
            </div>

            <!-- Habis -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-rose-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1">Habis</div>
                <div class="text-2xl font-bold text-rose-600 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $obatHabis }}
                </div>
            </div>

            <!-- Tersedia -->
            <div class="group bg-white rounded-xl border border-stone-200 p-4 hover:border-emerald-300 hover:shadow-md transition-all duration-300 cursor-default">
                <div class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1">Tersedia</div>
                <div class="text-2xl font-bold text-emerald-600 group-hover:scale-105 transition-transform origin-left duration-300">
                    {{ $totalObat - $obatHabis }}
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition-colors duration-300">
            <form method="GET" action="{{ route('apoteker.obat.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4" id="filterForm">
                <div class="flex-1">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-2">Cari Obat</label>
                    <div class="relative">
                        <input type="text" name="search" placeholder="Nama obat, kategori..." value="{{ request('search') }}"
                            class="w-full pl-10 pr-10 py-2.5 border border-stone-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white text-sm">
                        <svg class="absolute left-3.5 top-3 h-5 w-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        @if(request('search'))
                            <button type="button" onclick="document.querySelector('input[name=search]').value=''; document.getElementById('filterForm').submit();" 
                                class="absolute right-3 top-3 text-stone-400 hover:text-stone-600 transition-colors">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="flex flex-wrap items-end gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-2">Filter Stok</label>
                        <select name="stock_filter" class="border border-stone-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white">
                            <option value="">Semua Stok</option>
                            <option value="empty" {{ request('stock_filter') == 'empty' ? 'selected' : '' }}>Habis</option>
                            <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>Rendah</option>
                            <option value="available" {{ request('stock_filter') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        </select>
                    </div>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-colors">
                        Filter
                    </button>
                    @if(request('search') || request('stock_filter'))
                        <a href="{{ route('apoteker.obat.index') }}" class="px-5 py-2.5 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 hover:text-stone-900 transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Nama Obat</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Kategori</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Harga Jual</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Stok</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($obat as $item)
                        <tr class="group hover:bg-stone-50 transition-colors duration-150">
                            <!-- Name & Icon -->
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-10 h-10 bg-stone-100 rounded-lg flex items-center justify-center group-hover:bg-stone-200 transition-colors">
                                        <svg class="w-5 h-5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                            {{ $item->nama_obat }}
                                        </div>
                                        <div class="text-xs text-stone-500">{{ $item->jenis->jenis ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Category Badge -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-stone-100 text-stone-700 border border-stone-200">
                                    {{ $item->jenis->jenis ?? 'Umum' }}
                                </span>
                            </td>
                            
                            <!-- Price -->
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-stone-900">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</span>
                            </td>
                            
                            <!-- Stock -->
                            <td class="px-6 py-4">
                                <span class="text-sm font-medium text-stone-900">{{ $item->stok }}</span>
                                <span class="text-xs text-stone-500 ml-1">unit</span>
                            </td>
                            
                            <!-- Status Badge -->
                            <td class="px-6 py-4">
                                @if($item->stok == 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">Habis</span>
                                @elseif($item->stok < 5)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">Kritis</span>
                                @elseif($item->stok < 10)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">Rendah</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aman</span>
                                @endif
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('apoteker.obat.edit', $item->id) }}" 
                                       class="inline-flex items-center justify-center w-9 h-9 text-stone-600 bg-stone-100 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-colors" 
                                       title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('apoteker.obat.show', $item->id) }}" 
                                       class="inline-flex items-center justify-center w-9 h-9 text-stone-600 bg-stone-100 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-colors" 
                                       title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </div>
                                <p class="text-stone-600 font-medium">Tidak ada data obat</p>
                                <p class="text-stone-500 text-sm mt-1">Tambahkan obat pertama Anda untuk memulai</p>
                                <a href="{{ route('apoteker.obat.create') }}" 
                                   class="mt-4 inline-flex items-center px-4 py-2 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    Tambah Obat
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($obat->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-sm text-stone-600">
                        Menampilkan <span class="font-medium text-stone-900">{{ $obat->firstItem() }}</span> sampai <span class="font-medium text-stone-900">{{ $obat->lastItem() }}</span> dari <span class="font-medium text-stone-900">{{ $obat->total() }}</span>
                    </div>
                    <div class="flex items-center gap-1">
                        @if($obat->onFirstPage())
                            <span class="px-3 py-1.5 border border-stone-300 rounded-lg text-sm text-stone-400 cursor-not-allowed">Previous</span>
                        @else
                            <a href="{{ $obat->previousPageUrl() }}" class="px-3 py-1.5 border border-stone-300 rounded-lg text-sm text-stone-700 hover:bg-stone-100 hover:text-stone-900 transition-colors">Previous</a>
                        @endif

                        @foreach(range(1, $obat->lastPage()) as $page)
                            @if($page == $obat->currentPage())
                                <span class="px-3 py-1.5 bg-stone-900 text-white rounded-lg text-sm font-medium">{{ $page }}</span>
                            @elseif($page == 1 || $page == $obat->lastPage() || abs($page - $obat->currentPage()) <= 1)
                                <a href="{{ $obat->url($page) }}" class="px-3 py-1.5 border border-stone-300 rounded-lg text-sm text-stone-700 hover:bg-stone-100 hover:text-stone-900 transition-colors">{{ $page }}</a>
                            @elseif($page == $obat->currentPage() - 2 || $page == $obat->currentPage() + 2)
                                <span class="px-3 py-1.5 text-sm text-stone-400">...</span>
                            @endif
                        @endforeach

                        @if($obat->hasMorePages())
                            <a href="{{ $obat->nextPageUrl() }}" class="px-3 py-1.5 border border-stone-300 rounded-lg text-sm text-stone-700 hover:bg-stone-100 hover:text-stone-900 transition-colors">Next</a>
                        @else
                            <span class="px-3 py-1.5 border border-stone-300 rounded-lg text-sm text-stone-400 cursor-not-allowed">Next</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection