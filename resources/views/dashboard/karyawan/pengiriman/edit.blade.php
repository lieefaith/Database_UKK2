@extends('layouts.dashboard')

@section('title', 'Update Status Pengiriman')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-gray-200">
    <h2 class="text-xl font-bold mb-4">Update Status Pengiriman: {{ $pengiriman->no_invoice }}</h2>
    <form action="{{ route('karyawan.pengiriman.update', $pengiriman) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Status Pengiriman</label>
            <select name="status_kirim" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="Sedang dikirim" {{ $pengiriman->status_kirim == 'Sedang dikirim' ? 'selected' : '' }}>Sedang dikirim</option>
                <option value="Tiba di Tujuan" {{ $pengiriman->status_kirim == 'Tiba di Tujuan' ? 'selected' : '' }}>Tiba di Tujuan</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Kurir</label>
            <input type="text" name="nama_kurir" value="{{ $pengiriman->nama_kurir }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Telepon Kurir</label>
            <input type="text" name="telpon_kurir" value="{{ $pengiriman->telpon_kurir }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Keterangan</label>
            <textarea name="keterangan" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $pengiriman->keterangan }}</textarea>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('karyawan.pengiriman.index') }}" class="px-4 py-2 border rounded-lg text-gray-700">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
