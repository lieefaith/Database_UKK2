@extends('layouts.dashboard')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
                <p class="text-gray-600">Invoice: INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
            <a href="{{ route('karyawan.transaksi.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Items -->
                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Daftar Item</h3>
                    </div>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Qty</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transaksi->detailPenjualan as $detail)
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $detail->obat->nama_obat }}</div>
                                    <div class="text-xs text-gray-500">{{ $detail->obat->jenis->jenis ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 text-right text-sm text-gray-500">
                                    Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-900">
                                    {{ $detail->jumlah_beli }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-500">Subtotal</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                    Rp {{ number_format($transaksi->detailPenjualan->sum('subtotal'), 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-500">Ongkos Kirim</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                    Rp {{ number_format($transaksi->ongkos_kirim, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-gray-500">Biaya Aplikasi</td>
                                <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                    Rp {{ number_format($transaksi->biaya_app, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="bg-blue-50">
                                <td colspan="3" class="px-6 py-4 text-right text-lg font-bold text-blue-900">TOTAL BAYAR</td>
                                <td class="px-6 py-4 text-right text-lg font-bold text-blue-900">
                                    Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Customer Info -->
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan & Pengiriman</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Pelanggan</h4>
                            <p class="text-gray-900 font-medium">{{ $transaksi->pelanggan->nama_pelanggan }}</p>
                            <p class="text-gray-600 text-sm">{{ $transaksi->pelanggan->email }}</p>
                            <p class="text-gray-600 text-sm">{{ $transaksi->pelanggan->no_telepon ?? '-' }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-2">Pengiriman</h4>
                            <p class="text-gray-900 font-medium">
                                {{ $transaksi->jenisPengiriman->nama_ekspedisi }} - {{ ucfirst($transaksi->jenisPengiriman->jenis) }}
                            </p>
                            @php
                                $alamat = $transaksi->pengiriman->keterangan ?? $transaksi->pelanggan->alamat ?? '-';
                                $alamat = str_replace('Alamat: ', '', $alamat);
                            @endphp
                            <p class="text-gray-600 text-sm mt-1">Alamat Pengiriman: {{ $alamat }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Manager -->
            <div class="space-y-6">
                @php
                    $finalStatuses = ['Selesai', 'Bermasalah', 'Dibatalkan Pembeli', 'Dibatalkan Penjual'];
                    $isFinalStatus = in_array($transaksi->status_order, $finalStatuses);
                @endphp

                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Update Status Pesanan</h3>
                    
                    @if($isFinalStatus)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center space-x-2 text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span class="font-medium">Status transaksi sudah final dan tidak dapat diubah.</span>
                            </div>
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Saat Ini</label>
                                <div class="px-3 py-2 bg-white rounded-lg text-gray-700 font-medium border border-gray-300">
                                    {{ $transaksi->status_order }}
                                </div>
                            </div>
                            @if($transaksi->keterangan_status)
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Status</label>
                                <div class="px-3 py-2 bg-white rounded-lg text-gray-600 border border-gray-300 text-sm">
                                    {{ $transaksi->keterangan_status }}
                                </div>
                            </div>
                            @endif
                        </div>
                    @else
                    <form action="{{ route('karyawan.transaksi.update-status', $transaksi) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Saat Ini</label>
                            <div class="px-3 py-2 bg-gray-100 rounded-lg text-gray-700 font-medium border border-gray-200">
                                {{ $transaksi->status_order }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Update Status Ke</label>
                            <select name="status_order" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="Menunggu Konfirmasi" {{ $transaksi->status_order == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                <option value="Diproses" {{ $transaksi->status_order == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="Menunggu Kurir" {{ $transaksi->status_order == 'Menunggu Kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                                <option value="Dibatalkan Penjual" {{ $transaksi->status_order == 'Dibatalkan Penjual' ? 'selected' : '' }}>Dibatalkan Penjual</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Status (Opsional)</label>
                            <textarea name="keterangan_status" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="Contoh: Barang sedang disiapkan">{{ $transaksi->keterangan_status }}</textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-medium transition-colors">
                            Simpan Perubahan
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
