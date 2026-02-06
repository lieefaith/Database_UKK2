@extends('layouts.dashboard')

@section('title', 'Manajemen Obat - Admin')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Obat</h1>
                <p class="text-gray-600">Kelola stok dan data obat</p>
            </div>

        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Total Obat</div>
                <div class="text-2xl font-bold text-gray-900">{{ $totalObat }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Stok Rendah</div>
                <div class="text-2xl font-bold text-yellow-600">{{ $obatHampirHabis }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Habis</div>
                <div class="text-2xl font-bold text-red-600">{{ $obatHabis }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Tersedia</div>
                <div class="text-2xl font-bold text-green-600">{{ $totalObat - $obatHabis }}</div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <form method="GET" action="{{ route('admin.obat.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari obat atau kategori..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <select name="stok_filter" class="border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Semua Stok</option>
                        <option value="rendah" {{ request('stok_filter') == 'rendah' ? 'selected' : '' }}>Stok Rendah</option>
                        <option value="habis" {{ request('stok_filter') == 'habis' ? 'selected' : '' }}>Habis</option>
                        <option value="tersedia" {{ request('stok_filter') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Filter
                    </button>
                    @if(request('search') || request('stok_filter'))
                        <a href="{{ route('admin.obat.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Obat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Jual</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($obat as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->nama_obat }}</div>
                                        <div class="text-sm text-gray-500">{{ $item->jenis->jenis ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">{{ $item->jenis->jenis ?? 'Tidak Ada' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $item->stok }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->stok == 0)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Habis</span>
                                @elseif($item->stok < 5)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Kritis</span>
                                @elseif($item->stok < 10)
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Rendah</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aman</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.obat.show', $item->id) }}" class="text-blue-600 hover:text-blue-900" title="Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data obat
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($obat->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ $obat->firstItem() }} sampai {{ $obat->lastItem() }} dari {{ $obat->total() }}
                    </div>
                    <div class="flex space-x-2">
                        @if($obat->onFirstPage())
                            <span class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-400">Previous</span>
                        @else
                            <a href="{{ $obat->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Previous</a>
                        @endif

                        @foreach(range(1, $obat->lastPage()) as $page)
                            @if($page == $obat->currentPage())
                                <span class="px-3 py-1 bg-blue-600 text-white rounded text-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $obat->url($page) }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($obat->hasMorePages())
                            <a href="{{ $obat->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Next</a>
                        @else
                            <span class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-400">Next</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Update Stock Modal -->
    <div id="updateStockModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Stok Obat</h3>
            <form id="updateStockForm" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" id="obatId" name="obat_id">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Obat</label>
                    <input type="text" id="obatNama" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok Saat Ini</label>
                    <input type="text" id="currentStock" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50" readonly>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok Baru</label>
                    <input type="number" name="stok" id="newStock" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" min="0" required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Alasan perubahan stok..." required></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openUpdateStockModal(id, nama, stok) {
            document.getElementById('obatId').value = id;
            document.getElementById('obatNama').value = nama;
            document.getElementById('currentStock').value = stok;
            document.getElementById('newStock').value = stok;
            document.getElementById('updateStockForm').action = `/dashboard/admin/obat/${id}/update-stok`;
            document.getElementById('updateStockModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('updateStockModal').classList.add('hidden');
        }

        // Close modal on outside click
        document.getElementById('updateStockModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
@endsection
