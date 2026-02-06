@extends('layouts.dashboard')

@section('title', 'Edit Distributor')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-gray-200">
    <h2 class="text-xl font-bold mb-4">Edit Distributor</h2>
    <form action="{{ route('pemilik.distributor.update', $distributor) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Distributor</label>
            <input type="text" name="nama_distributor" value="{{ $distributor->nama_distributor }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
            <input type="text" name="telepon" value="{{ $distributor->telepon }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea name="alamat" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>{{ $distributor->alamat }}</textarea>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('pemilik.distributor.index') }}" class="px-4 py-2 border rounded-lg text-gray-700">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
