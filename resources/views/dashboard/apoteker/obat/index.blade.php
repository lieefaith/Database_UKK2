@extends('layouts.dashboard')

@section('title', 'Manajemen Obat - Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Obat</h1>
                <p class="text-gray-600">Kelola stok dan data obat</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('apoteker.obat.create') }}"
                    class="px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white rounded-lg hover:from-blue-700 hover:to-cyan-700 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Tambah Obat
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Total Obat</div>
                <div class="text-2xl font-bold text-gray-900">{{ $totalObat }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Stok Rendah</div>
                <div class="text-2xl font-bold text-yellow-600">{{ $obatHampirHabis }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Habis</div>
                <div class="text-2xl font-bold text-red-600">{{ $obatHabis }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Tersedia</div>
                <div class="text-2xl font-bold text-green-600">{{ $totalObat - $obatHabis }}</div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <form method="GET" action="{{ route('apoteker.obat.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4" id="filterForm">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Cari obat..." value="{{ request('search') }}"
                            class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        @if(request('search'))
                            <button type="button" onclick="document.querySelector('input[name=search]').value=''; document.getElementById('filterForm').submit();" 
                                class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
                <div class="flex space-x-3">
                    <select name="stock_filter" class="border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Semua Stok</option>
                        <option value="empty" {{ request('stock_filter') == 'empty' ? 'selected' : '' }}>Habis</option>
                        <option value="low" {{ request('stock_filter') == 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="available" {{ request('stock_filter') == 'available' ? 'selected' : '' }}>Tersedia</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Filter
                    </button>
                    @if(request('search') || request('stock_filter'))
                        <a href="{{ route('apoteker.obat.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Obat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Jual</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($obat as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->nama_obat }}</div>
                                        <div class="text-sm text-gray-500">{{ $item->jenis->jenis ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">{{ $item->jenis->jenis ?? 'Tidak Ada' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $item->stok }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->stok == 0)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Habis</span>
                                @elseif($item->stok < 5)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Kritis</span>
                                @elseif($item->stok < 10)
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Rendah</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aman</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <a href="{{ route('apoteker.obat.edit', $item->id) }}" class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('apoteker.obat.show', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data obat
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($obat->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ $obat->firstItem() }} sampai {{ $obat->lastItem() }} dari {{ $obat->total() }}
                    </div>
                    <div class="flex space-x-2">
                        @if($obat->onFirstPage())
                            <span class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-400">Previous</span>
                        @else
                            <a href="{{ $obat->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Previous</a>
                        @endif

                        @foreach(range(1, $obat->lastPage()) as $page)
                            @if($page == $obat->currentPage())
                                <span class="px-3 py-1 bg-blue-600 text-white rounded text-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $obat->url($page) }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($obat->hasMorePages())
                            <a href="{{ $obat->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Next</a>
                        @else
                            <span class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-400">Next</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
