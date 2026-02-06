@extends('layouts.dashboard')

@section('title', 'Tambah Obat Baru - Admin')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tambah Obat Baru</h1>
                <p class="text-gray-600">Tambahkan data obat baru ke sistem</p>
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

        <!-- Create Form -->
        <form action="{{ route('admin.obat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column - Basic Info -->
                <div class="space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h3>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Obat *</label>
                                <input type="text" name="nama_obat" required
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Contoh: Paracetamol 500mg">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Obat *</label>
                                <select name="id_jenis" required
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Pilih Jenis Obat</option>
                                    @foreach($jenisObat as $jenis)
                                    <option value="{{ $jenis->id }}">{{ $jenis->jenis }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Harga Jual *</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500">Rp</span>
                                    </div>
                                    <input type="number" name="harga_jual" required min="0"
                                           class="w-full pl-12 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                           placeholder="0">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Stok Awal *</label>
                                <input type="number" name="stok" required min="0"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="0">
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h3>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Obat *</label>
                            <textarea name="deskripsi_obat" rows="6" required
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Deskripsikan obat secara lengkap, termasuk indikasi, cara penggunaan, efek samping, dll."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Images & Preview -->
                <div class="space-y-6">
                    <!-- Images Upload -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Obat</h3>
                        <p class="text-sm text-gray-600 mb-4">Unggah foto obat (maksimal 3 foto)</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Foto 1 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-500">
                                <input type="file" name="foto1" id="foto1" class="hidden" accept="image/*" onchange="previewImage(event, 'preview1')">
                                <label for="foto1" class="cursor-pointer">
                                    <div class="h-40 bg-gray-100 rounded-lg flex flex-col items-center justify-center mb-2">
                                        <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-sm text-gray-600">Foto Utama</span>
                                    </div>
                                    <div id="preview1" class="hidden">
                                        <img class="h-40 w-full object-cover rounded-lg mb-2">
                                    </div>
                                    <span class="text-xs text-blue-600">Unggah Foto</span>
                                </label>
                            </div>

                            <!-- Foto 2 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-500">
                                <input type="file" name="foto2" id="foto2" class="hidden" accept="image/*" onchange="previewImage(event, 'preview2')">
                                <label for="foto2" class="cursor-pointer">
                                    <div class="h-40 bg-gray-100 rounded-lg flex flex-col items-center justify-center mb-2">
                                        <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        <span class="text-sm text-gray-600">Foto 2 (Opsional)</span>
                                    </div>
                                    <div id="preview2" class="hidden">
                                        <img class="h-40 w-full object-cover rounded-lg mb-2">
                                    </div>
                                    <span class="text-xs text-blue-600">Unggah Foto</span>
                                </label>
                            </div>

                            <!-- Foto 3 -->
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-500">
                                <input type="file" name="foto3" id="foto3" class="hidden" accept="image/*" onchange="previewImage(event, 'preview3')">
                                <label for="foto3" class="cursor-pointer">
                                    <div class="h-40 bg-gray-100 rounded-lg flex flex-col items-center justify-center mb-2">
                                        <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        <span class="text-sm text-gray-600">Foto 3 (Opsional)</span>
                                    </div>
                                    <div id="preview3" class="hidden">
                                        <img class="h-40 w-full object-cover rounded-lg mb-2">
                                    </div>
                                    <span class="text-xs text-blue-600">Unggah Foto</span>
                                </label>
                            </div>
                        </div>

                        <div class="mt-4 text-xs text-gray-500">
                            <p>• Ukuran maksimal: 2MB per foto</p>
                            <p>• Format: JPG, PNG, JPEG</p>
                            <p>• Disarankan: 600x400 piksel</p>
                        </div>
                    </div>

                    <!-- Drug Information -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Tambahan</h3>

                        <div class="space-y-3">
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Pastikan informasi obat sudah sesuai dan akurat</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                                <span>Periksa harga jual sudah sesuai dengan ketentuan</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Stok awal akan langsung tersedia untuk penjualan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">
                        <div class="flex space-x-3">
                            <button type="reset"
                                    class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                Reset Form
                            </button>
                            <button type="submit"
                                    class="flex-1 px-4 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-lg hover:from-green-700 hover:to-emerald-700">
                                Simpan Obat Baru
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
            const label = input.nextElementSibling;
            const defaultDiv = label.querySelector('div:first-child');
            const previewContainer = document.getElementById(previewId);
            const previewImage = previewContainer.querySelector('img');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    defaultDiv.classList.add('hidden');
                    previewContainer.classList.remove('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            // Remove dots before submit just in case
            const hargaInput = this.querySelector('input[name="harga_jual"]');
            hargaInput.value = hargaInput.value.replace(/\./g, '');
            
            const stokInput = this.querySelector('input[name="stok"]');
            stokInput.value = stokInput.value.replace(/\./g, '');
            
            if (parseInt(hargaInput.value) <= 0) {
                e.preventDefault();
                alert('Harga jual harus lebih dari 0');
                return;
            }

            if (parseInt(stokInput.value) < 0) {
                e.preventDefault();
                alert('Stok tidak boleh negatif');
                return;
            }

            // Confirm before submit
            if (!confirm('Simpan data obat baru?')) {
                e.preventDefault();
            }
        });
    </script>
@endsection
