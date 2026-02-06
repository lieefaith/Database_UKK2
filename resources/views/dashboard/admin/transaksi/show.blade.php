@extends('layouts.dashboard')

@section('title', 'Detail Transaksi - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Transaksi</h1>
            <p class="text-gray-600">Invoice: INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.transaksi.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Kembali ke Daftar
            </a>
            <a href="{{ route('admin.transaksi.print', $transaksi->id) }}" target="_blank" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Print Invoice
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Order Details -->
        <div class="lg:col-span-2">
            <!-- Order Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Informasi Pesanan</h2>
                        <p class="text-gray-600">Tanggal: {{ $transaksi->tgl_penjualan->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="text-right">
                        @php
                            $statusColors = [
                                'menunggu' => 'bg-yellow-100 text-yellow-800',
                                'diproses' => 'bg-blue-100 text-blue-800',
                                'dikirim' => 'bg-purple-100 text-purple-800',
                                'selesai' => 'bg-green-100 text-green-800',
                                'dibatalkan' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-sm rounded-full {{ $statusColors[$transaksi->status_order] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($transaksi->status_order) }}
                        </span>
                    </div>
                </div>

                <!-- Order Items -->
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Produk dalam Pesanan</h3>
                <div class="space-y-4">
                    @foreach($transaksi->detailPenjualan as $item)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-16 h-16 rounded-lg overflow-hidden mr-4">
                                @if($item->obat->foto1)
                                <img src="{{ asset('storage/' . $item->obat->foto1) }}"
                                     alt="{{ $item->obat->nama_obat }}"
                                     class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                    </svg>
                                </div>
                                @endif
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $item->obat->nama_obat }}</div>
                                <div class="text-sm text-gray-600">{{ $item->obat->jenis->jenis ?? 'Obat' }}</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-medium text-gray-900">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</div>
                            <div class="text-sm text-gray-600">x{{ $item->jumlah_beli }}</div>
                            <div class="font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="mt-6 border-t border-gray-200 pt-6">
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Subtotal</span>
                            <span>Rp {{ number_format($transaksi->detailPenjualan->sum('subtotal'), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span>Rp {{ number_format($transaksi->ongkos_kirim, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Layanan</span>
                            <span>Rp {{ number_format($transaksi->biaya_app, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between text-lg font-semibold">
                                <span class="text-gray-900">Total</span>
                                <span class="text-gray-900">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pelanggan</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Data Pelanggan</h4>
                        <div class="space-y-2">
                            <div>
                                <div class="text-sm text-gray-600">Nama</div>
                                <div class="font-medium">{{ $transaksi->pelanggan->nama_pelanggan ?? 'Walk-in Customer' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Email</div>
                                <div class="font-medium">{{ $transaksi->pelanggan->email ?? '-' }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Telepon</div>
                                <div class="font-medium">{{ $transaksi->pelanggan->no_telp ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Alamat Pengiriman</h4>
                        @if($transaksi->pelanggan)
                        <div class="space-y-2">
                            <div class="font-medium">{{ $transaksi->pelanggan->alamat1 }}</div>
                            <div class="text-gray-600">{{ $transaksi->pelanggan->kota1 }}, {{ $transaksi->pelanggan->propinsi1 }}</div>
                            <div class="text-gray-600">Kode Pos: {{ $transaksi->pelanggan->kodepos1 }}</div>
                        </div>
                        @else
                        <div class="text-gray-600">Tidak ada alamat (walk-in customer)</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Payment & Shipping -->
        <div>
            <!-- Payment Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pembayaran</h3>

                <div class="space-y-4">
                    <div>
                        <div class="text-sm text-gray-600">Metode Pembayaran</div>
                        <div class="font-medium">{{ $transaksi->metodeBayar->metode_pembayaran ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-600">Status Pembayaran</div>
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            Lunas
                        </span>
                    </div>

                    <div>
                        <div class="text-sm text-gray-600">Waktu Pembayaran</div>
                        <div class="font-medium">{{ $transaksi->tgl_penjualan->format('d M Y, H:i') }}</div>
                    </div>

                    @if($transaksi->metodeBayar && $transaksi->metodeBayar->no_rekening)
                    <div>
                        <div class="text-sm text-gray-600">No. Rekening</div>
                        <div class="font-medium">{{ $transaksi->metodeBayar->no_rekening }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Pengiriman</h3>

                <div class="space-y-4">
                    <div>
                        <div class="text-sm text-gray-600">Metode Pengiriman</div>
                        <div class="font-medium">{{ $transaksi->jenisPengiriman->jenis ?? 'Tidak dikirim' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-600">Ekspedisi</div>
                        <div class="font-medium">{{ $transaksi->jenisPengiriman->nama_ekspedisi ?? '-' }}</div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-600">Ongkos Kirim</div>
                        <div class="font-medium">Rp {{ number_format($transaksi->ongkos_kirim, 0, ',', '.') }}</div>
                    </div>

                    @if($transaksi->pengiriman)
                    <div>
                        <div class="text-sm text-gray-600">No. Resi</div>
                        <div class="font-medium">{{ $transaksi->pengiriman->no_invoice }}</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Order Actions (Status Update) Removed for Admin -->
        </div>
    </div>

    <!-- Timeline Removed as per user request for no dummy data -->
</div>
@endsection
