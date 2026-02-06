@extends('layouts.dashboard')

@section('title', 'Detail Obat - Admin')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Obat</h1>
                <p class="text-gray-600">Informasi lengkap obat</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.obat.index') }}"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>

            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column - Basic Info -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Nama Obat</label>
                            <div class="text-gray-900 font-medium text-lg">{{ $obat->nama_obat }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Jenis Obat</label>
                            <div class="text-gray-900">{{ $obat->jenis->jenis ?? '-' }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Harga Jual</label>
                            <div class="text-gray-900 font-bold text-lg">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Stok Saat Ini</label>
                            <div class="flex items-center">
                                <span class="text-gray-900 font-bold text-lg mr-3">{{ $obat->stok }}</span>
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

                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Deskripsi Obat</label>
                            <div class="text-gray-900 whitespace-pre-line bg-gray-50 p-3 rounded-lg">{{ $obat->deskripsi_obat }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Images -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Obat</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if ($obat->foto1)
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Foto Utama</p>
                                <img src="{{ Storage::url($obat->foto1) }}" class="w-full h-48 object-cover rounded-lg border border-gray-200">
                            </div>
                        @endif

                        @if ($obat->foto2)
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Foto 2</p>
                                <img src="{{ Storage::url($obat->foto2) }}" class="w-full h-48 object-cover rounded-lg border border-gray-200">
                            </div>
                        @endif

                        @if ($obat->foto3)
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Foto 3</p>
                                <img src="{{ Storage::url($obat->foto3) }}" class="w-full h-48 object-cover rounded-lg border border-gray-200">
                            </div>
                        @endif
                        
                        @if (!$obat->foto1 && !$obat->foto2 && !$obat->foto3)
                            <div class="col-span-2 text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                                Tidak ada foto tersedia
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
