@extends('layouts.dashboard')

@section('title', 'Verifikasi Resep - Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Verifikasi Resep</h1>
                <p class="text-gray-600">Verifikasi resep dari pelanggan</p>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Total Resep</div>
                <div class="text-2xl font-bold text-gray-900">{{ $resep->total() }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Menunggu</div>
                <div class="text-2xl font-bold text-yellow-600">{{ $resep->count() }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Diterima</div>
                <div class="text-2xl font-bold text-green-600">24</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Ditolak</div>
                <div class="text-2xl font-bold text-red-600">8</div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Invoice</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($resep as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">INV-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->pelanggan->nama_pelanggan ?? 'Guest' }}</div>
                                        <div class="text-sm text-gray-500">{{ $item->pelanggan->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $item->created_at->format('d M Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $item->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Menunggu</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex space-x-2">
                                    <a href="{{ route('apoteker.resep.show', $item) }}" class="text-blue-600 hover:text-blue-900">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <button onclick="openVerifyModal({{ $item->id }})" class="text-green-600 hover:text-green-900" title="Verifikasi">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada resep yang perlu diverifikasi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($resep->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ $resep->firstItem() }} sampai {{ $resep->lastItem() }} dari {{ $resep->total() }}
                    </div>
                    <div class="flex space-x-2">
                        @if($resep->onFirstPage())
                            <span class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-400">Previous</span>
                        @else
                            <a href="{{ $resep->previousPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Previous</a>
                        @endif

                        @foreach(range(1, $resep->lastPage()) as $page)
                            @if($page == $resep->currentPage())
                                <span class="px-3 py-1 bg-blue-600 text-white rounded text-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $resep->url($page) }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($resep->hasMorePages())
                            <a href="{{ $resep->nextPageUrl() }}" class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Next</a>
                        @else
                            <span class="px-3 py-1 border border-gray-300 rounded text-sm text-gray-400">Next</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Verify Modal -->
    <div id="verifyModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Verifikasi Resep</h3>
            <form id="verifyForm" method="POST">
                @csrf
                <input type="hidden" id="resepId" name="resep_id">

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Verifikasi</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="status" value="diterima" class="h-4 w-4 text-green-600 focus:ring-green-500" checked>
                            <span class="ml-3 text-sm text-gray-700">Terima Resep</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="status" value="ditolak" class="h-4 w-4 text-red-600 focus:ring-red-500">
                            <span class="ml-3 text-sm text-gray-700">Tolak Resep</span>
                        </label>
                    </div>
                </div>

                <div id="rejectReason" class="mb-6 hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="catatan" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Berikan alasan penolakan..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeVerifyModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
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
        function openVerifyModal(resepId) {
            document.getElementById('resepId').value = resepId;
            document.getElementById('verifyForm').action = `/dashboard/apoteker/resep/${resepId}/verify`;
            document.getElementById('verifyModal').classList.remove('hidden');
        }

        function closeVerifyModal() {
            document.getElementById('verifyModal').classList.add('hidden');
        }

        // Tampilkan textarea untuk alasan jika status ditolak
        document.querySelectorAll('input[name="status"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const rejectReason = document.getElementById('rejectReason');
                if (this.value === 'ditolak') {
                    rejectReason.classList.remove('hidden');
                    rejectReason.querySelector('textarea').required = true;
                } else {
                    rejectReason.classList.add('hidden');
                    rejectReason.querySelector('textarea').required = false;
                }
            });
        });

        // Close modal on outside click
        document.getElementById('verifyModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeVerifyModal();
            }
        });
    </script>
@endsection
