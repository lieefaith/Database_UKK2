@extends('layouts.dashboard')

@section('title', 'Edit Metode Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border border-gray-200">
    <h2 class="text-xl font-bold mb-4">Edit Metode Pembayaran</h2>
    <form action="{{ route('pemilik.metode-bayar.update', $metodeBayar) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
            <input type="text" name="metode_pembayaran" value="{{ $metodeBayar->metode_pembayaran }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Tempat Bayar / Atas Nama</label>
            <input type="text" name="tempat_bayar" value="{{ $metodeBayar->tempat_bayar }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">No. Rekening (Opsional)</label>
            <input type="text" name="no_rekening" value="{{ $metodeBayar->no_rekening }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Logo Pembayaran (Opsional)</label>
            @if($metodeBayar->url_logo)
                <div class="mt-2 mb-3">
                    <img src="{{ asset('storage/' . $metodeBayar->url_logo) }}" alt="Current logo" class="h-16 w-auto object-contain rounded border border-gray-200 p-2 bg-white">
                    <p class="text-xs text-gray-500 mt-1">Logo saat ini</p>
                </div>
            @endif
            <input type="file" name="url_logo" accept="image/*"
                class="mt-1 block w-full text-sm text-gray-500
                file:mr-4 file:py-2 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-blue-100 file:text-blue-700
                hover:file:bg-blue-200">
            <p class="mt-1 text-xs text-gray-500">Upload logo baru jika ingin mengganti. Format: JPG, PNG, maksimal 2MB</p>
            @error('url_logo')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('pemilik.metode-bayar.index') }}" class="px-4 py-2 border rounded-lg text-gray-700">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Simpan Perubahan</button>
        </div>
    </form>
</div>

<script>
// Live preview when selecting new image
document.querySelector('input[name="url_logo"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('img[alt="Current logo"]');
            if (preview) {
                preview.src = e.target.result;
            } else {
                // Create preview if not exists
                const container = document.querySelector('input[name="url_logo"]').parentElement;
                const existingDiv = container.querySelector('.mt-2.mb-3');
                if (!existingDiv) {
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'mt-2 mb-3';
                    previewDiv.innerHTML = `
                        <img src="${e.target.result}" alt="Current logo" class="h-16 w-auto object-contain rounded border border-gray-200 p-2 bg-white">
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
