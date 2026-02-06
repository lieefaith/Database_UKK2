@extends('layouts.dashboard')

@section('title', 'Tambah Jenis Pengiriman')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-gray-200">
    <h2 class="text-xl font-bold mb-4">Tambah Jenis Pengiriman</h2>
    <form action="{{ route('pemilik.jenis-pengiriman.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Ekspedisi</label>
            <input type="text" name="nama_ekspedisi" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Jenis Layanan</label>
            <select name="jenis" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                <option value="">Pilih Jenis</option>
                <option value="regular">Regular</option>
                <option value="ekonomi">Ekonomi</option>
                <option value="kargo">Kargo</option>
                <option value="sameday">Sameday</option>
                <option value="standar">Standar</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Logo Ekspedisi <span class="text-red-600">*</span></label>
            <input type="file" name="logo_ekspedisi" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="mt-1 text-xs text-gray-500">Wajib upload logo. Format: JPG, PNG, GIF, SVG. Max: 2MB</p>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('pemilik.jenis-pengiriman.index') }}" class="px-4 py-2 border rounded-lg text-gray-700">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
        </div>
    </form>
</div>

<script>
// Live preview when selecting image
document.querySelector('input[name="logo_ekspedisi"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const container = document.querySelector('input[name="logo_ekspedisi"]').parentElement;
            let previewDiv = container.querySelector('.preview-container');
            
            if (!previewDiv) {
                previewDiv = document.createElement('div');
                previewDiv.className = 'preview-container mt-2 mb-3';
                container.insertBefore(previewDiv, container.querySelector('input[type="file"]'));
            }
            
            previewDiv.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="h-16 w-auto object-contain rounded border border-gray-200 p-2 bg-white">
                <p class="text-xs text-gray-500 mt-1">Preview logo ekspedisi</p>
            `;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
