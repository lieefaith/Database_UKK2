@extends('layouts.dashboard')

@section('title', $pelanggan->nama_pelanggan . ' - Detail')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $pelanggan->nama_pelanggan }}</h1>
            <p class="text-gray-600">Detail informasi pelanggan</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.pelanggan.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Profile & Info -->
        <div class="lg:col-span-2">
            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <div class="flex items-center mb-6">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-cyan-500 flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr($pelanggan->nama_pelanggan, 0, 1)) }}
                    </div>
                    <div class="ml-6">
                        <h2 class="text-xl font-bold text-gray-900">{{ $pelanggan->nama_pelanggan }}</h2>
                        <p class="text-gray-600">Pelanggan sejak {{ $pelanggan->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-gray-900">{{ $pelanggan->email }}</span>
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span class="text-gray-900">{{ $pelanggan->no_telp }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Transaksi</span>
                                <span class="font-medium">{{ $pelanggan->penjualan()->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Belanja</span>
                                <span class="font-medium">Rp {{ number_format($pelanggan->penjualan()->sum('total_bayar'), 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Transaksi Bulan Ini</span>
                                <span class="font-medium">{{ $pelanggan->penjualan()->whereMonth('tgl_penjualan', now()->month)->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Addresses -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h3>

                <div class="space-y-4">
                    <!-- Address 1 -->
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start mb-2">
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">Utama</span>
                        </div>
                        <div class="text-gray-900">{{ $pelanggan->alamat1 }}</div>
                        <div class="text-gray-600 mt-1">{{ $pelanggan->kota1 }}, {{ $pelanggan->propinsi1 }} {{ $pelanggan->kodepos1 }}</div>
                    </div>

                    <!-- Address 2 -->
                    @if($pelanggan->alamat2)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="text-gray-900">{{ $pelanggan->alamat2 }}</div>
                        <div class="text-gray-600 mt-1">{{ $pelanggan->kota2 }}, {{ $pelanggan->propinsi2 }} {{ $pelanggan->kodepos2 }}</div>
                    </div>
                    @endif

                    <!-- Address 3 -->
                    @if($pelanggan->alamat3)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="text-gray-900">{{ $pelanggan->alamat3 }}</div>
                        <div class="text-gray-600 mt-1">{{ $pelanggan->kota3 }}, {{ $pelanggan->propinsi3 }} {{ $pelanggan->kodepos3 }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    <!-- Transaction History -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Transaksi</h3>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pelanggan->penjualan()->latest()->limit(10)->get() as $trans)
                    <tr>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">INV-{{ str_pad($trans->id, 6, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3 text-sm">{{ $trans->tgl_penjualan->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-sm">Rp {{ number_format($trans->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $trans->status_order == 'Selesai' ? 'bg-green-100 text-green-800' : 
                                   ($trans->status_order == 'Menunggu Konfirmasi' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                {{ $trans->status_order }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.transaksi.show', $trans->id) }}" class="text-blue-600 hover:text-blue-900 text-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-sm text-gray-500">Belum ada riwayat transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
