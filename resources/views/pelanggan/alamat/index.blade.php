@extends('layouts.front')

@section('title', 'Kelola Alamat')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Kelola Alamat Pengiriman</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @for ($i = 1; $i <= 3; $i++)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-900">Alamat {{ $i }}</h2>
                        <span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded">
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
                            <p class="font-medium text-gray-900">{{ $alamat }}</p>
                            <p>{{ $kota }}, {{ $propinsi }} {{ $kodepos }}</p>
                        </div>
                    @else
                        <div class="mb-4 text-sm text-gray-400 h-24 flex items-center justify-center bg-gray-50 rounded border border-dashed border-gray-200">
                            Belum ada alamat tersimpan
                        </div>
                    @endif

                    <button onclick="openModal('{{ $i }}', '{{ $alamat }}', '{{ $kota }}', '{{ $propinsi }}', '{{ $kodepos }}')" 
                            class="w-full py-2 px-4 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50 transition font-medium">
                        {{ $hasAddress ? 'Ubah Alamat' : 'Tambah Alamat' }}
                    </button>
                </div>
            @endfor
        </div>
    </div>
</div>

<!-- Modal -->
<div id="addressModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form action="{{ route('pelanggan.alamat.update') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="slot" id="modalSlot">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modalTitle">Edit Alamat</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="alamat" id="modalAlamat" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kota</label>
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
                        Simpan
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
    function openModal(slot, alamat, kota, propinsi, kodepos) {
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
