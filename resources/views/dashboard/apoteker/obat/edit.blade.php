@extends('layouts.dashboard')

@section('title', 'Edit Obat - Apoteker')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Data Obat</h1>
                <p class="text-gray-600">Perbarui informasi obat</p>
            </div>
            <a href="{{ route('apoteker.obat.index') }}"
                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <form action="{{ route('apoteker.obat.update', $obat) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column - Basic Info -->
                <div class="space-y-6">
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Obat *</label>
                                <input type="text" name="nama_obat" value="{{ $obat->nama_obat }}" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Obat *</label>
                                <select name="id_jenis" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Pilih Jenis Obat</option>
                                    @foreach ($jenisObat as $jenis)
                                        <option value="{{ $jenis->id }}"
                                            {{ $obat->id_jenis == $jenis->id ? 'selected' : '' }}>
                                            {{ $jenis->jenis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">Rp</span>
                                    </div>
                                    <input type="number" name="harga_jual" value="{{ $obat->harga_jual }}" required min="0"
                                        class="w-full pl-12 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Stok Saat Ini (Hanya Admin yang dapat mengubah)</label>
                                <input type="number" name="stok" value="{{ $obat->stok }}" readonly
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-500 cursor-not-allowed">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Obat *</label>
                                <textarea name="deskripsi_obat" rows="6" required
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $obat->deskripsi_obat }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Images -->
                <div class="space-y-6">
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Obat</h3>
                        <p class="text-sm text-gray-600 mb-4">Unggah foto baru untuk mengubah (maksimal 3 foto)</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Foto 1 -->
                            <div
                                class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-500 relative">
                                <input type="file" name="foto1" id="foto1" class="hidden" accept="image/*"
                                    onchange="previewImage(event, 'preview1')">
                                <label for="foto1" class="cursor-pointer block">
                                    <div id="preview1" class="{{ $obat->foto1 ? '' : 'hidden' }}">
                                        @if ($obat->foto1)
                                            <img src="{{ Storage::url($obat->foto1) }}"
                                                class="h-40 w-full object-cover rounded-lg mb-2">
                                        @else
                                            <img class="h-40 w-full object-cover rounded-lg mb-2">
                                        @endif
                                    </div>
                                    <div
                                        class="{{ $obat->foto1 ? 'hidden' : 'flex' }} h-40 bg-gray-100 rounded-lg flex-col items-center justify-center mb-2">
                                        <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-sm text-gray-600">Ganti Foto 1</span>
                                    </div>
                                    <span class="text-xs text-blue-600">Klik untuk ubah</span>
                                </label>
                            </div>

                            <!-- Foto 2 -->
                            <div
                                class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-500 relative">
                                <input type="file" name="foto2" id="foto2" class="hidden" accept="image/*"
                                    onchange="previewImage(event, 'preview2')">
                                <label for="foto2" class="cursor-pointer block">
                                    <div id="preview2" class="{{ $obat->foto2 ? '' : 'hidden' }}">
                                        @if ($obat->foto2)
                                            <img src="{{ Storage::url($obat->foto2) }}"
                                                class="h-40 w-full object-cover rounded-lg mb-2">
                                        @else
                                            <img class="h-40 w-full object-cover rounded-lg mb-2">
                                        @endif
                                    </div>
                                    <div
                                        class="{{ $obat->foto2 ? 'hidden' : 'flex' }} h-40 bg-gray-100 rounded-lg flex-col items-center justify-center mb-2">
                                        <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        <span class="text-sm text-gray-600">Ganti Foto 2</span>
                                    </div>
                                    <span class="text-xs text-blue-600">Klik untuk ubah</span>
                                </label>
                            </div>

                            <!-- Foto 3 -->
                            <div
                                class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-500 relative">
                                <input type="file" name="foto3" id="foto3" class="hidden" accept="image/*"
                                    onchange="previewImage(event, 'preview3')">
                                <label for="foto3" class="cursor-pointer block">
                                    <div id="preview3" class="{{ $obat->foto3 ? '' : 'hidden' }}">
                                        @if ($obat->foto3)
                                            <img src="{{ Storage::url($obat->foto3) }}"
                                                class="h-40 w-full object-cover rounded-lg mb-2">
                                        @else
                                            <img class="h-40 w-full object-cover rounded-lg mb-2">
                                        @endif
                                    </div>
                                    <div
                                        class="{{ $obat->foto3 ? 'hidden' : 'flex' }} h-40 bg-gray-100 rounded-lg flex-col items-center justify-center mb-2">
                                        <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        <span class="text-sm text-gray-600">Ganti Foto 3</span>
                                    </div>
                                    <span class="text-xs text-blue-600">Klik untuk ubah</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <div class="flex space-x-3">
                            <button type="reset"
                                class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                Reset Perubahan
                            </button>
                            <button type="submit"
                                class="flex-1 px-4 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewImage(event, previewId) {
            const input = event.target;
            const container = input.parentElement;
            const defaultDiv = container.querySelector('div.flex'); // Select the flex container (default state)
            const previewDiv = document.getElementById(previewId);
            const previewImage = previewDiv.querySelector('img');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    if (defaultDiv) defaultDiv.classList.add('hidden');
                    if (defaultDiv) defaultDiv.classList.remove('flex');
                    previewDiv.classList.remove('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
        
        // Sanitize on submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const hargaInput = this.querySelector('input[name="harga_jual"]');
            hargaInput.value = hargaInput.value.replace(/\./g, '');
            
            const stokInput = this.querySelector('input[name="stok"]');
            stokInput.value = stokInput.value.replace(/\./g, '');
        });
    </script>
@endsection
