@extends('layouts.dashboard')

@section('title', 'Edit Jenis Pengiriman')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-gray-200">
    <h2 class="text-xl font-bold mb-4">Edit Jenis Pengiriman</h2>
    <form action="{{ route('pemilik.jenis-pengiriman.update', $jenisPengiriman) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Ekspedisi</label>
            <input type="text" name="nama_ekspedisi" value="{{ $jenisPengiriman->nama_ekspedisi }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Jenis Layanan</label>
            <select name="jenis" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                <option value="regular" {{ $jenisPengiriman->jenis == 'regular' ? 'selected' : '' }}>Regular</option>
                <option value="ekonomi" {{ $jenisPengiriman->jenis == 'ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                <option value="kargo" {{ $jenisPengiriman->jenis == 'kargo' ? 'selected' : '' }}>Kargo</option>
                <option value="sameday" {{ $jenisPengiriman->jenis == 'sameday' ? 'selected' : '' }}>Sameday</option>
                <option value="standar" {{ $jenisPengiriman->jenis == 'standar' ? 'selected' : '' }}>Standar</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Logo Ekspedisi</label>
            @if($jenisPengiriman->logo_ekspedisi)
                <div class="mb-2">
                    <img src="{{ asset($jenisPengiriman->logo_ekspedisi) }}" alt="Logo" class="h-16 w-auto object-contain border rounded p-2">
                </div>
            @endif
            <input type="file" name="logo_ekspedisi" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah logo. Format: JPG, PNG, GIF, SVG. Max: 2MB</p>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('pemilik.jenis-pengiriman.index') }}" class="px-4 py-2 border rounded-lg text-gray-700">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
// Live preview when selecting new image
document.querySelector('input[name="logo_ekspedisi"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('img[alt="Logo"]');
            if (preview) {
                // Update existing preview
                preview.src = e.target.result;
            } else {
                // Create new preview if doesn't exist
                const container = document.querySelector('input[name="logo_ekspedisi"]').parentElement;
                const previewDiv = document.createElement('div');
                previewDiv.className = 'mb-2';
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" alt="Logo" class="h-16 w-auto object-contain border rounded p-2">
                `;
                container.insertBefore(previewDiv, container.querySelector('input[type="file"]'));
            }
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
