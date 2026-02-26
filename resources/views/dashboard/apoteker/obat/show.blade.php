@extends('layouts.dashboard')

@section('title', 'Detail Obat - Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('apoteker.obat.index') }}" 
                       class="p-2 text-stone-400 hover:text-stone-700 hover:bg-stone-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Detail Obat</h1>
                        <p class="mt-1 text-stone-600 text-sm">Informasi lengkap data obat Apotekita</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('apoteker.obat.edit', $obat->id) }}"
                   class="group inline-flex items-center px-4 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2 group-hover:rotate-12 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Data
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Images -->
            <div class="space-y-4">
                <!-- Main Image -->
                <div class="bg-white rounded-2xl border border-stone-200 p-4 hover:border-stone-300 transition-colors duration-300">
                    @if($obat->foto1)
                        <img src="{{ Storage::url($obat->foto1) }}" alt="{{ $obat->nama_obat }}" 
                             class="w-full h-64 object-cover rounded-xl bg-stone-50">
                    @else
                        <div class="w-full h-64 bg-stone-100 rounded-xl flex items-center justify-center">
                            <svg class="w-16 h-16 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Thumbnail Grid -->
                @if($obat->foto2 || $obat->foto3)
                <div class="grid grid-cols-2 gap-4">
                    @if($obat->foto2)
                    <div class="bg-white rounded-xl border border-stone-200 p-2 hover:border-stone-300 transition-colors duration-300">
                        <img src="{{ Storage::url($obat->foto2) }}" alt="{{ $obat->nama_obat }} 2" 
                             class="w-full h-24 object-cover rounded-lg bg-stone-50">
                    </div>
                    @endif
                    @if($obat->foto3)
                    <div class="bg-white rounded-xl border border-stone-200 p-2 hover:border-stone-300 transition-colors duration-300">
                        <img src="{{ Storage::url($obat->foto3) }}" alt="{{ $obat->nama_obat }} 3" 
                             class="w-full h-24 object-cover rounded-lg bg-stone-50">
                    </div>
                    @endif
                </div>
                @endif

                <!-- Quick Stats -->
                <div class="bg-white rounded-2xl border border-stone-200 p-5">
                    <h3 class="text-sm font-semibold text-stone-900 mb-4">Status Stok</h3>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-stone-600">Stok Saat Ini</span>
                            <span class="text-lg font-bold text-stone-900">{{ $obat->stok }} unit</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-stone-600">Status</span>
                            @if($obat->stok == 0)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">Habis</span>
                            @elseif($obat->stok < 5)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">Kritis</span>
                            @elseif($obat->stok < 10)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">Rendah</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aman</span>
                            @endif
                        </div>
                        @if($obat->stok < 10 && $obat->stok > 0)
                        <div class="pt-3 border-t border-stone-200">
                            <div class="flex items-center gap-2 text-amber-700 text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Perlu restock segera</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Main Info Card -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 hover:border-stone-300 transition-colors duration-300">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-semibold text-stone-900">{{ $obat->nama_obat }}</h2>
                            @if($obat->jenis)
                            <span class="inline-flex items-center mt-2 px-2.5 py-1 rounded-lg text-xs font-medium bg-stone-100 text-stone-700 border border-stone-200">
                                {{ $obat->jenis->jenis }}
                            </span>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-stone-500 mb-1">Harga Jual</p>
                            <p class="text-2xl font-bold text-stone-900">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Info Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 pt-4 border-t border-stone-200">
                        <div>
                            <p class="text-xs text-stone-500 uppercase tracking-wide mb-1">Kode Obat</p>
                            <p class="text-sm font-medium text-stone-900 font-mono">{{ str_pad($obat->id, 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-stone-500 uppercase tracking-wide mb-1">Kategori</p>
                            <p class="text-sm font-medium text-stone-900">{{ $obat->jenis->jenis ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-stone-500 uppercase tracking-wide mb-1">Update Terakhir</p>
                            <p class="text-sm font-medium text-stone-900">{{ $obat->updated_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Description Card -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 hover:border-stone-300 transition-colors duration-300">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="text-sm font-semibold text-stone-900">Deskripsi Obat</h3>
                    </div>
                    @if($obat->deskripsi_obat)
                    <div class="prose prose-stone max-w-none text-sm text-stone-700 leading-relaxed">
                        {!! nl2br(e($obat->deskripsi_obat)) !!}
                    </div>
                    @else
                    <p class="text-sm text-stone-500 italic">Tidak ada deskripsi untuk obat ini.</p>
                    @endif
                </div>

                <!-- Additional Info Card -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 hover:border-stone-300 transition-colors duration-300">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="text-sm font-semibold text-stone-900">Informasi Tambahan</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-stone-50 rounded-xl">
                            <p class="text-xs text-stone-500 mb-1">Dibuat Pada</p>
                            <p class="text-sm font-medium text-stone-900">{{ $obat->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div class="p-4 bg-stone-50 rounded-xl">
                            <p class="text-xs text-stone-500 mb-1">Terakhir Diupdate</p>
                            <p class="text-sm font-medium text-stone-900">{{ $obat->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('apoteker.obat.edit', $obat->id) }}" 
                       class="inline-flex items-center px-5 py-2.5 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Obat
                    </a>
                    <a href="{{ route('apoteker.obat.index') }}" 
                       class="inline-flex items-center px-5 py-2.5 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 hover:text-stone-900 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection