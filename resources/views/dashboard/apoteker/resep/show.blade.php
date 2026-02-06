@extends('layouts.dashboard')

@section('title', 'Detail Resep - Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Resep</h1>
                <p class="text-gray-600">Verifikasi resep dari pelanggan</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('apoteker.resep.index') }}"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Prescription Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Prescription Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Prescription Header -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <div class="flex items-center mb-2">
                                <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-800 font-semibold mr-3">
                                    Menunggu Verifikasi
                                </span>
                                <span class="text-sm text-gray-600">{{ $resep->created_at->format('d M Y H:i') }}</span>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">Resep #{{ str_pad($resep->id, 6, '0', STR_PAD_LEFT) }}</h2>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-green-600">Rp {{ number_format($resep->total_bayar, 0, ',', '.') }}</div>
                            <div class="text-sm text-gray-600">{{ $resep->detailPenjualan->count() }} item</div>
                        </div>
                    </div>
                </div>

                <!-- Prescription Image -->
                @if($resep->url_resep)
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Resep</h3>
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <img src="{{ asset('storage/' . $resep->url_resep) }}"
                             alt="Resep Dokter"
                             class="w-full h-auto max-h-96 object-contain">
                    </div>
                    <div class="mt-4 flex justify-center">
                        <a href="{{ asset('storage/' . $resep->url_resep) }}" target="_blank"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Lihat Full Size
                        </a>
                    </div>
                </div>
                @endif

                <!-- Prescription Items -->
                <div class="bg-white rounded-xl border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Daftar Obat dalam Resep</h3>
                        <p class="text-sm text-gray-600">Verifikasi ketersediaan dan kesesuaian obat</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Obat</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Tersedia</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($resep->detailPenjualan as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                                </svg>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $item->obat->nama_obat }}</div>
                                                <div class="text-sm text-gray-500">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                            {{ $item->obat->jenis->jenis ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $item->obat->stok }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $item->jumlah_beli }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item->obat->stok >= $item->jumlah_beli)
                                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Tersedia</span>
                                        @elseif($item->obat->stok > 0)
                                            <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Stok Kurang</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Habis</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column - Customer Info & Actions -->
            <div class="space-y-6">
                <!-- Customer Information -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h3>

                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ strtoupper(substr($resep->pelanggan->nama_pelanggan ?? 'P', 0, 1)) }}
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-900">{{ $resep->pelanggan->nama_pelanggan ?? 'Guest' }}</p>
                                <p class="text-sm text-gray-600">{{ $resep->pelanggan->email ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">No. Telepon:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $resep->pelanggan->no_telp ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Total Transaksi:</span>
                                <span class="text-sm font-semibold text-green-600">{{ $resep->pelanggan->penjualan->count() ?? 0 }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Bergabung:</span>
                                <span class="text-sm text-gray-900">{{ $resep->pelanggan->created_at->format('d M Y') ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Verification Actions -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Verifikasi Resep</h3>

                    <form action="{{ route('apoteker.resep.verify', $resep) }}" method="POST" id="verificationForm">
                        @csrf

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Verifikasi *</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="status" value="diterima"
                                               class="h-4 w-4 text-green-600 focus:ring-green-500" checked>
                                        <span class="ml-3 text-sm text-gray-700">Terima Resep</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="status" value="ditolak"
                                               class="h-4 w-4 text-red-600 focus:ring-red-500">
                                        <span class="ml-3 text-sm text-gray-700">Tolak Resep</span>
                                    </label>
                                </div>
                            </div>

                            <div id="rejectionReason" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan *</label>
                                <textarea name="catatan" rows="3"
                                          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Berikan alasan penolakan resep..."></textarea>
                                <p class="mt-1 text-xs text-gray-500">
                                    Alasan akan dikirimkan ke pelanggan melalui email/notifikasi.
                                </p>
                            </div>

                            <!-- Stock Availability Check -->
                            <div class="border-t border-gray-200 pt-4 mt-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-medium text-gray-700">Cek Ketersediaan Stok:</span>
                                    <button type="button" onclick="checkStockAvailability()"
                                            class="text-sm text-blue-600 hover:text-blue-900">
                                        Refresh
                                    </button>
                                </div>

                                <div id="stockStatus" class="space-y-2">
                                    @php
                                        $allAvailable = true;
                                        $someAvailable = false;
                                        $allUnavailable = true;
                                    @endphp

                                    @foreach($resep->detailPenjualan as $item)
                                    @php
                                        $available = $item->obat->stok >= $item->jumlah_beli;
                                        if ($available) {
                                            $allUnavailable = false;
                                            $someAvailable = true;
                                        } else {
                                            $allAvailable = false;
                                        }
                                    @endphp
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">{{ $item->obat->nama_obat }}</span>
                                        @if($available)
                                            <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Tersedia</span>
                                        @elseif($item->obat->stok > 0)
                                            <span class="text-xs px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">Stok Kurang</span>
                                        @else
                                            <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-800">Habis</span>
                                        @endif
                                    </div>
                                    @endforeach

                                    @if($allAvailable)
                                    <div class="mt-3 p-3 bg-green-50 rounded-lg">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <p class="text-sm text-green-700">Semua obat tersedia</p>
                                        </div>
                                    </div>
                                    @elseif($someAvailable)
                                    <div class="mt-3 p-3 bg-yellow-50 rounded-lg">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                            </svg>
                                            <p class="text-sm text-yellow-700">Beberapa obat stok kurang/habis</p>
                                        </div>
                                    </div>
                                    @else
                                    <div class="mt-3 p-3 bg-red-50 rounded-lg">
                                        <div class="flex items-center">
                                            <svg class="w-5 h-5 text-red-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <p class="text-sm text-red-700">Semua obat stok kurang/habis</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="border-t border-gray-200 pt-4">
                                <div class="flex space-x-3">
                                    <button type="button" onclick="window.history.back()"
                                            class="flex-1 px-4 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                        Batal
                                    </button>
                                    <button type="submit"
                                            class="flex-1 px-4 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold rounded-lg hover:from-green-700 hover:to-emerald-700">
                                        Simpan Verifikasi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Prescription Notes -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Catatan Resep</h3>

                    <div class="space-y-3">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-sm text-gray-600">
                                Pastikan resep sesuai dengan aturan yang berlaku dan obat yang diminta sesuai dengan resep dokter.
                            </p>
                        </div>
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-yellow-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            <p class="text-sm text-gray-600">
                                Untuk obat keras, pastikan resep asli dari dokter dan belum kadaluarsa.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle rejection reason textarea
        document.querySelectorAll('input[name="status"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const rejectionReason = document.getElementById('rejectionReason');
                const textarea = rejectionReason.querySelector('textarea');

                if (this.value === 'ditolak') {
                    rejectionReason.classList.remove('hidden');
                    textarea.required = true;
                } else {
                    rejectionReason.classList.add('hidden');
                    textarea.required = false;
                }
            });
        });

        function checkStockAvailability() {
            // In real implementation, this would make an AJAX call to check stock
            // For now, just show a loading state and refresh
            const stockStatus = document.getElementById('stockStatus');
            const originalContent = stockStatus.innerHTML;

            stockStatus.innerHTML = `
                <div class="flex justify-center py-4">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                </div>
            `;

            setTimeout(() => {
                location.reload(); // Refresh page to get latest stock
            }, 1000);
        }

        // Form submission confirmation
        document.getElementById('verificationForm').addEventListener('submit', function(e) {
            const status = this.querySelector('input[name="status"]:checked').value;
            const confirmMessage = status === 'diterima'
                ? 'Terima resep ini? Setelah diterima, stok akan dikurangi dan pesanan diproses.'
                : 'Tolak resep ini? Alasan penolakan akan dikirim ke pelanggan.';

            if (!confirm(confirmMessage)) {
                e.preventDefault();
                return false;
            }

            // Show loading
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = `
                <div class="flex items-center justify-center">
                    <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-2"></div>
                    Memproses...
                </div>
            `;
            submitButton.disabled = true;
        });
    </script>
@endsection
