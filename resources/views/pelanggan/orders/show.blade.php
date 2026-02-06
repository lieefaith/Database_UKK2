@extends('layouts.front')

@section('main')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Back Button -->
        <a href="{{ route('pelanggan.orders.index', ['page' => request('page')]) }}" class="inline-flex items-center text-gray-600 hover:text-blue-600 mb-6 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Riwayat
        </a>

        <!-- Order Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between md:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Detail Pesanan</h1>
                    <p class="text-gray-500 mt-1">Order ID: <span class="font-mono font-medium text-gray-900">INV-{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span></p>
                    <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($order->tgl_penjualan)->format('d F Y, H:i') }}</p>
                </div>
                <div class="mt-4 md:mt-0 text-right">
                    @php
                        $statusColors = [
                            'Menunggu Konfirmasi' => 'bg-yellow-100 text-yellow-800',
                            'Diproses' => 'bg-blue-100 text-blue-800',
                            'Dikirim' => 'bg-purple-100 text-purple-800',
                            'Menunggu Kurir' => 'bg-purple-100 text-purple-800',
                            'Selesai' => 'bg-green-100 text-green-800',
                            'Dibatalkan' => 'bg-red-100 text-red-800',
                            'Dibatalkan Pembeli' => 'bg-red-100 text-red-800',
                            'Dibatalkan Penjual' => 'bg-red-100 text-red-800',
                            'Bermasalah' => 'bg-red-100 text-red-800',
                        ];
                        $statusColor = $statusColors[$order->status_order] ?? 'bg-gray-100 text-gray-800';
                    @endphp
                    <span class="inline-block px-4 py-2 rounded-lg text-sm font-bold {{ $statusColor }}">
                        {{ $order->status_order }}
                    </span>
                </div>
            </div>

            <!-- Tracking Progress -->
            @if(!in_array($order->status_order, ['Dibatalkan', 'Dibatalkan Penjual', 'Dibatalkan Pembeli']))
            <div class="mt-8 relative">
                <div class="absolute top-1/2 left-0 w-full h-1 bg-gray-200 -translate-y-1/2 rounded-full"></div>
                @php
                    $steps = ['Menunggu Konfirmasi', 'Diproses', 'Menunggu Kurir', 'Selesai'];
                    $currentStepIndex = array_search($order->status_order, $steps);
                    if ($currentStepIndex === false) {
                        // Fallback mapping if status might be slightly different or legacy
                        if ($order->status_order == 'Dikirim') $currentStepIndex = 2;
                        else $currentStepIndex = -1;
                    }
                @endphp
                <div class="relative flex justify-between">
                    @foreach($steps as $index => $step)
                        <div class="flex flex-col items-center relative z-10 group">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center border-2 
                                {{ $index <= $currentStepIndex ? 'bg-blue-600 border-blue-600 text-white' : 'bg-white border-gray-300 text-gray-300' }} 
                                transition-colors duration-300">
                                @if($index <= $currentStepIndex)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    <span class="text-xs">{{ $index + 1 }}</span>
                                @endif
                            </div>
                            <span class="mt-2 text-xs font-medium {{ $index <= $currentStepIndex ? 'text-blue-600' : 'text-gray-400' }}">
                                {{ $step }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Rejection/Cancellation Notice -->
        @if(in_array($order->status_order, ['Dibatalkan Penjual', 'Dibatalkan']) && $order->keterangan_status)
        <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-6 mb-6">
            <div class="flex items-start">
                <svg class="w-6 h-6 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-red-900 mb-2">Pesanan Ditolak oleh Apoteker</h3>
                    <div class="bg-white rounded-lg p-4 border border-red-200">
                        <p class="text-sm font-medium text-gray-700 mb-1">Alasan Penolakan:</p>
                        <p class="text-sm text-gray-900">{{ $order->keterangan_status }}</p>
                    </div>
                    <p class="text-xs text-red-700 mt-3">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Stok obat telah dikembalikan. Silakan periksa resep Anda dan lakukan pemesanan ulang jika diperlukan.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Shipping & Payment Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Shipping Info -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                        Informasi Pengiriman
                    </h3>
                    <div class="space-y-3 text-sm">
                        <div class="grid grid-cols-3">
                            <span class="text-gray-500">Ekspedisi</span>
                            <span class="col-span-2 font-medium text-gray-900">
                                {{ $order->jenisPengiriman->nama_ekspedisi ?? '-' }} - {{ $order->jenisPengiriman->jenis ?? '' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-3">
                            <span class="text-gray-500">No. Resi</span>
                            <span class="col-span-2 font-medium text-gray-900 uppercase">
                                {{ $order->pengiriman->no_invoice ?? '-' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-3">
                            <span class="text-gray-500">Alamat</span>
                            <span class="col-span-2 font-medium text-gray-900">
                                @php
                                    $alamat = $order->pengiriman->keterangan ?? $order->pelanggan->alamat ?? '-';
                                    $alamat = str_replace('Alamat: ', '', $alamat);
                                @endphp
                                {{ $alamat }}
                            </span>
                        </div>
                        @if($order->pengiriman && $order->pengiriman->status_kirim)
                        <div class="grid grid-cols-3">
                            <span class="text-gray-500">Status Kurir</span>
                            <span class="col-span-2 font-medium text-blue-600">
                                {{ $order->pengiriman->status_kirim }}
                            </span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Order Items -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-900">Daftar Produk</h3>
                    </div>
                    <ul class="divide-y divide-gray-200">
                        @foreach($order->detailPenjualan as $detail)
                        <li class="p-4 flex items-center">
                            @if($detail->obat->foto1)
                                <img src="{{ asset('storage/' . $detail->obat->foto1) }}" class="w-16 h-16 rounded object-cover border border-gray-200 mr-4">
                            @else
                                <div class="w-16 h-16 rounded bg-gray-100 flex items-center justify-center text-gray-400 mr-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h4 class="font-medium text-gray-900">{{ $detail->obat->nama_obat ?? 'Produk dihapus' }}</h4>
                                <p class="text-sm text-gray-500">{{ $detail->jumlah_beli }} x Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</p>
                            </div>
                            <span class="font-bold text-gray-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Rincian Pembayaran</h3>
                    <div class="space-y-3 text-sm pb-4 border-b border-gray-100">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Harga Barang</span>
                            <span class="font-medium">Rp {{ number_format($order->detailPenjualan->sum('subtotal'), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ongkos Kirim</span>
                            <span class="font-medium">Rp {{ number_format($order->ongkos_kirim, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Layanan</span>
                            <span class="font-medium">Rp {{ number_format($order->biaya_app, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="pt-4 flex justify-between items-center mb-6">
                        <span class="font-bold text-gray-900">Total Belanja</span>
                        <span class="text-xl font-bold text-blue-600">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</span>
                    </div>

                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Metode Pembayaran</p>
                        <p class="font-medium text-gray-900 flex items-center">
                            <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $order->metodeBayar->metode_pembayaran ?? '-' }}
                        </p>
                    </div>

                    @if($order->status_order == 'Menunggu Konfirmasi')
                    <div class="mt-4">
                        <form action="{{ route('pelanggan.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status_order" value="Dibatalkan Pembeli">
                            <button type="submit" class="w-full py-3 bg-white border border-red-300 text-red-600 rounded-xl hover:bg-red-50 font-medium transition-colors duration-200" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                                Batalkan Pesanan
                            </button>
                        </form>
                        <p class="text-xs text-gray-500 mt-2 text-center">Pesanan hanya dapat dibatalkan sebelum diproses oleh apoteker.</p>
                    </div>
                    @elseif(in_array($order->status_order, ['Dikirim', 'Menunggu Kurir']))
                    <div class="mt-4 space-y-3">
                        <form action="{{ route('pelanggan.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status_order" value="Selesai">
                            <button type="submit" class="w-full py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 font-medium transition-colors duration-200" onclick="return confirm('Pastikan barang sudah diterima dengan baik. Lanjutkan?')">
                                Pesanan Diterima / Selesai
                            </button>
                        </form>
                        
                        <form action="{{ route('pelanggan.orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status_order" value="Bermasalah">
                            <button type="submit" class="w-full py-3 bg-white border border-yellow-500 text-yellow-600 rounded-xl hover:bg-yellow-50 font-medium transition-colors duration-200" onclick="return confirm('Laporkan pesanan bermasalah?')">
                                Laporkan Masalah
                            </button>
                        </form>
                    </div>
                    @elseif($order->status_order == 'Selesai')
                    <div class="mt-4">
                        <div class="w-full py-3 bg-green-50 text-green-700 rounded-xl font-medium text-center border border-green-200">
                             Pesanan Selesai
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
