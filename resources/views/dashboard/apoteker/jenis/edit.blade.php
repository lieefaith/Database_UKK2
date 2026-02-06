@extends('layouts.dashboard')

@section('title', 'Edit Kategori Obat')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-gray-200">
    <h2 class="text-xl font-bold mb-4">Edit Kategori Obat</h2>
    <form action="{{ route('apoteker.jenis.update', $jenis) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Nama Jenis / Kategori</label>
            <input type="text" name="jenis" value="{{ $jenis->jenis }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            @error('jenis')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="deskripsi_jenis" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>{{ $jenis->deskripsi_jenis }}</textarea>
            @error('deskripsi_jenis')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Icon/Gambar Kategori (Opsional)</label>
            @if($jenis->image_url)
                <div class="mt-2 mb-3">
                    <img src="{{ asset('storage/' . $jenis->image_url) }}" alt="Current image" class="h-20 w-20 object-cover rounded-lg border border-gray-200">
                    <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                </div>
            @endif
            <input type="file" name="image_url" accept="image/*"
                class="mt-1 block w-full text-sm text-gray-500
                file:mr-4 file:py-2 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-blue-100 file:text-blue-700
                hover:file:bg-blue-200">
            <p class="mt-1 text-xs text-gray-500">Upload gambar baru jika ingin mengganti. Format: JPG, PNG, maksimal 2MB</p>
            @error('image_url')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('apoteker.jenis.index') }}" class="px-4 py-2 border rounded-lg text-gray-700">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
// Live preview when selecting new image
document.querySelector('input[name="image_url"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('img[alt="Current image"]');
            if (preview) {
                preview.src = e.target.result;
            } else {
                // Create preview if not exists
                const container = document.querySelector('input[name="image_url"]').parentElement;
                const existingDiv = container.querySelector('.mt-2.mb-3');
                if (!existingDiv) {
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'mt-2 mb-3';
                    previewDiv.innerHTML = `
                        <img src="${e.target.result}" alt="Current image" class="h-20 w-20 object-cover rounded-lg border border-gray-200">
                        <p class="text-xs text-gray-500 mt-1">Preview gambar baru</p>
                    `;
                    container.insertBefore(previewDiv, container.querySelector('input[type="file"]'));
                }
            }
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
