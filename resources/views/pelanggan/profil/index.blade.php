@extends('layouts.front')

@section('title', 'Pengaturan Akun')

@section('main')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold mb-6 text-gray-900">Pengaturan Akun</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div x-data="{ activeTab: 'biodata' }" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <!-- Tabs Header -->
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <button @click="activeTab = 'biodata'" 
                        :class="{ 'border-blue-500 text-blue-600': activeTab === 'biodata', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'biodata' }"
                        class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors duration-200">
                        Biodata Diri
                    </button>
                    <button @click="activeTab = 'alamat'" 
                        :class="{ 'border-blue-500 text-blue-600': activeTab === 'alamat', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'alamat' }"
                        class="w-1/2 py-4 px-1 text-center border-b-2 font-medium text-sm transition-colors duration-200">
                        Alamat Pengiriman
                    </button>
                </nav>
            </div>

            <div class="p-6">
                <!-- Biodata Tab -->
                <div x-show="activeTab === 'biodata'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">
                    <form action="{{ route('pelanggan.profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="space-y-6 max-w-2xl mx-auto">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" autocomplete="name"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" value="{{ $pelanggan->email }}" disabled autocomplete="username"
                                    class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 text-gray-500 shadow-sm cursor-not-allowed">
                                <p class="mt-1 text-xs text-gray-500">Email tidak dapat diubah.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                                <input type="text" name="no_telp" value="{{ old('no_telp', $pelanggan->no_telp) }}" autocomplete="tel"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Foto Profil -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Foto Profil (Opsional)</label>
                                @if($pelanggan->foto)
                                    <div class="mt-2 mb-3">
                                        <img src="{{ asset('storage/' . $pelanggan->foto) }}" alt="Foto Profil" id="previewFoto" class="h-24 w-24 object-cover rounded-full border-2 border-gray-200">
                                        <p class="text-xs text-gray-500 mt-1">Foto profil saat ini</p>
                                    </div>
                                @else
                                    <div class="mt-2 mb-3" id="previewFotoContainer" style="display: none;">
                                        <img src="" alt="Preview" id="previewFoto" class="h-24 w-24 object-cover rounded-full border-2 border-gray-200">
                                        <p class="text-xs text-gray-500 mt-1">Preview foto baru</p>
                                    </div>
                                @endif
                                <input type="file" name="foto" accept="image/*" id="inputFoto"
                                    class="mt-1 block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-100 file:text-blue-700
                                    hover:file:bg-blue-200">
                                <p class="mt-1 text-xs text-gray-500">Format: JPG, PNG, maksimal 2MB</p>
                            </div>

                            <!-- Upload KTP -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Foto KTP (Opsional)</label>
                                @if($pelanggan->url_ktp)
                                    <div class="mt-2 mb-3">
                                        <img src="{{ asset('storage/' . $pelanggan->url_ktp) }}" alt="KTP" id="previewKTP" class="h-32 w-auto object-contain rounded-lg border border-gray-200">
                                        <p class="text-xs text-gray-500 mt-1">KTP saat ini</p>
                                    </div>
                                @else
                                    <div class="mt-2 mb-3" id="previewKTPContainer" style="display: none;">
                                        <img src="" alt="Preview" id="previewKTP" class="h-32 w-auto object-contain rounded-lg border border-gray-200">
                                        <p class="text-xs text-gray-500 mt-1">Preview KTP baru</p>
                                    </div>
                                @endif
                                <input type="file" name="url_ktp" accept="image/*" id="inputKTP"
                                    class="mt-1 block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-100 file:text-blue-700
                                    hover:file:bg-blue-200">
                                <p class="mt-1 text-xs text-gray-500">Upload foto KTP untuk verifikasi. Format: JPG, PNG, maksimal 2MB</p>
                            </div>

                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Ubah Password</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Password Baru</label>
                                        <input type="password" name="password" autocomplete="new-password"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengubah password.</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" autocomplete="new-password"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4">
                                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition shadow-sm">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Alamat Tab -->
                <div x-show="activeTab === 'alamat'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" style="display: none;">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @for ($i = 1; $i <= 3; $i++)
                            <div class="bg-gray-50 rounded-xl border border-gray-200 p-5 hover:border-blue-300 transition-colors">
                                <div class="flex justify-between items-center mb-4">
                                    <h2 class="text-lg font-bold text-gray-900">Alamat {{ $i }}</h2>
                                    <span class="px-2 py-1 text-xs font-semibold {{ $i == 1 ? 'bg-blue-100 text-blue-700' : 'bg-gray-200 text-gray-600' }} rounded">
                                        {{ $i == 1 ? 'Utama' : 'Alternatif' }}
                                    </span>
                                </div>
            
                                @php
                                    $alamat = $pelanggan->{"alamat{$i}"};
                                    $kota = $pelanggan->{"kota{$i}"};
                                    $propinsi = $pelanggan->{"propinsi{$i}"};
                                    $kodepos = $pelanggan->{"kodepos{$i}"};
                                    $hasAddress = !empty($alamat);
                                @endphp
            
                                @if($hasAddress)
                                    <div class="mb-4 text-sm text-gray-600 h-24 overflow-hidden">
                                        <p class="font-medium text-gray-900 mb-1 line-clamp-2">{{ $alamat }}</p>
                                        <p class="text-xs">{{ $kota }}, {{ $propinsi }}</p>
                                        <p class="text-xs">{{ $kodepos }}</p>
                                    </div>
                                @else
                                    <div class="mb-4 text-sm text-gray-400 h-24 flex flex-col items-center justify-center bg-white rounded border border-dashed border-gray-300">
                                        <svg class="w-6 h-6 mb-1 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>Kosong</span>
                                    </div>
                                @endif
            
                                <button 
                                    data-slot="{{ $i }}"
                                    data-alamat="{{ $alamat }}"
                                    data-kota="{{ $kota }}"
                                    data-propinsi="{{ $propinsi }}"
                                    data-kodepos="{{ $kodepos }}"
                                    onclick="openModal(this)" 
                                    class="w-full py-2 px-4 border {{ $hasAddress ? 'border-gray-300 text-gray-700 bg-white hover:bg-gray-50' : 'border-blue-600 text-blue-600 hover:bg-blue-50' }} rounded-lg transition font-medium text-sm">
                                    {{ $hasAddress ? 'Ubah Alamat' : 'Tambah Alamat' }}
                                </button>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="addressModal" class="fixed inset-0 z-[999] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-transparent backdrop-blur-md transition-opacity" aria-hidden="true" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full relative z-10">
            <form action="{{ route('pelanggan.alamat.update') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="slot" id="modalSlot">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalTitle">Edit Alamat</h3>
                        <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-500">
                            <span class="sr-only">Close</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="alamat" id="modalAlamat" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan"></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
                                <input type="text" name="kota" id="modalKota" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                                <input type="text" name="propinsi" id="modalPropinsi" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                            <input type="text" name="kodepos" id="modalKodepos" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Simpan Alamat
                    </button>
                    <button type="button" onclick="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Live preview for profile photo
document.getElementById('inputFoto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('previewFoto');
            const container = document.getElementById('previewFotoContainer');
            preview.src = e.target.result;
            if (container) {
                container.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);
    }
});

// Live preview for KTP
document.getElementById('inputKTP').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('previewKTP');
            const container = document.getElementById('previewKTPContainer');
            preview.src = e.target.result;
            if (container) {
                container.style.display = 'block';
            }
        };
        reader.readAsDataURL(file);
    }
});

// Address modal functions
    function openModal(button) {
        const slot = button.getAttribute('data-slot');
        const alamat = button.getAttribute('data-alamat');
        const kota = button.getAttribute('data-kota');
        const propinsi = button.getAttribute('data-propinsi');
        const kodepos = button.getAttribute('data-kodepos');

        document.getElementById('modalSlot').value = slot;
        document.getElementById('modalAlamat').value = alamat || '';
        document.getElementById('modalKota').value = kota || '';
        document.getElementById('modalPropinsi').value = propinsi || '';
        document.getElementById('modalKodepos').value = kodepos || '';
        document.getElementById('modalTitle').textContent = 'Edit Alamat ' + slot;
        document.getElementById('addressModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('addressModal').classList.add('hidden');
    }
</script>
@endsection
