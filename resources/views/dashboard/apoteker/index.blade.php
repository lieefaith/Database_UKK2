@extends('layouts.dashboard')

@section('title', 'Dashboard Apoteker')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Apoteker</h1>
                <p class="text-gray-600">Manajemen obat dan resep</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('apoteker.obat.index') }}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white rounded-lg hover:from-blue-700 hover:to-cyan-700 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    Kelola Obat
                </a>
                <a href="{{ route('apoteker.resep.index') }}" class="px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg hover:from-green-700 hover:to-emerald-700 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Verifikasi Resep
                </a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Total Obat</div>
                <div class="text-2xl font-bold text-gray-900">{{ $stats['total_obat'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Habis</div>
                <div class="text-2xl font-bold text-red-600">{{ $stats['obat_habis'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Stok Rendah</div>
                <div class="text-2xl font-bold text-yellow-600">{{ $stats['obat_stok_rendah'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Stok Aman</div>
                <div class="text-2xl font-bold text-green-600">{{ $stats['obat_stok_aman'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Jenis Obat</div>
                <div class="text-2xl font-bold text-blue-600">{{ $stats['jenis_obat'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Pembelian Bulan Ini</div>
                <div class="text-2xl font-bold text-purple-600">{{ $stats['pembelian_bulan_ini'] }}</div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 gap-6">
            <!-- Obat Habis -->
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Obat Habis</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Obat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($expiringSoon as $obat)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $obat->nama_obat }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $obat->stok }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($obat->stok == 0)
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Habis</span>
                                    @elseif($obat->stok < 5)
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Kritis</span>
                                    @elseif($obat->stok < 10)
                                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Rendah</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aman</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada obat dengan stok rendah
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-200">
                    <a href="{{ route('apoteker.obat.index') }}" class="text-sm text-blue-600 hover:text-blue-900 font-medium">
                        Lihat semua obat →
                    </a>
                </div>
            </div>
        </div>

        <!-- Obat Terlaris -->
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Obat Terlaris Bulan Ini</h3>
                <p class="text-sm text-gray-600">Obat dengan penjualan tertinggi</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Obat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Terjual</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trend</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($stockMovement as $item)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $item->nama_obat }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $item->terjual_bulan_ini }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-green-600">Rp {{ number_format($item->terjual_bulan_ini * 25000, 0, ',', '.') }}</div>
                            </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($item->trend_percentage > 0)
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                            ↑ {{ $item->trend_percentage }}%
                                        </span>
                                    @elseif($item->trend_percentage < 0)
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                            ↓ {{ abs($item->trend_percentage) }}%
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                            - 0%
                                        </span>
                                    @endif
                                </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                Belum ada data penjualan bulan ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
