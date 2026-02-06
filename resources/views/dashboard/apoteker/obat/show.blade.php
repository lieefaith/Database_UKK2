@extends('layouts.dashboard')

@section('title', 'Detail Obat - Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Obat</h1>
                <p class="text-gray-600">Informasi lengkap data obat</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('apoteker.obat.edit', $obat->id) }}"
                   class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Data
                </a>
                <a href="{{ route('apoteker.obat.index') }}"
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Images -->
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Obat</h3>
                <div class="space-y-4">
                    @if($obat->foto1)
                        <img src="{{ Storage::url($obat->foto1) }}" alt="{{ $obat->nama_obat }}" class="w-full rounded-lg shadow-sm">
                    @else
                        <div class="w-full h-48 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                            No Image
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        @if($obat->foto2)
                            <img src="{{ Storage::url($obat->foto2) }}" alt="{{ $obat->nama_obat }} 2" class="w-full rounded-lg shadow-sm h-32 object-cover">
                        @endif
                        @if($obat->foto3)
                            <img src="{{ Storage::url($obat->foto3) }}" alt="{{ $obat->nama_obat }} 3" class="w-full rounded-lg shadow-sm h-32 object-cover">
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Main Info -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Utama</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Nama Obat</p>
                            <p class="text-base font-medium text-gray-900">{{ $obat->nama_obat }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Kategori</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $obat->jenis->jenis ?? '-' }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Harga Jual</p>
                            <p class="text-lg font-bold text-blue-600">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Stok Saat Ini</p>
                            <div class="flex items-center">
                                <span class="text-base font-medium text-gray-900 mr-2">{{ $obat->stok }}</span>
                                @if($obat->stok == 0)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Habis</span>
                                @elseif($obat->stok < 5)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Kritis</span>
                                @elseif($obat->stok < 10)
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Rendah</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aman</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi Obat</h3>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($obat->deskripsi_obat)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
