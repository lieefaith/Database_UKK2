@extends('layouts.dashboard')

@section('title', 'Edit Stok Obat')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-gray-200">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Update Stok Obat</h2>
        <p class="text-gray-600">Sesuaikan jumlah stok untuk {{ $obat->nama_obat }}</p>
    </div>

    <form action="{{ route('admin.stok.update', $obat->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-600">Kode Obat</span>
                <span class="font-medium">{{ $obat->kode_obat ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Kategori</span>
                <span class="font-medium">{{ $obat->jenis->jenis ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Harga Jual</span>
                <span class="font-medium">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</span>
            </div>
        </div>

        <div>
            <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Stok</label>
            <input type="number" name="stok" id="stok" value="{{ old('stok', $obat->stok) }}" 
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                min="0" required>
            <p class="mt-1 text-xs text-gray-500">Masukkan jumlah stok fisik yang tersedia saat ini.</p>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.stok.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
