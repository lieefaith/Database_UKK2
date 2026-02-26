@extends('layouts.dashboard')

@section('title', 'Dashboard Apoteker')

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    <!-- Main Content (Kiri) -->
    <div class="flex-1 space-y-6">
        <!-- Header -->
        <div class="bg-white p-6 rounded-2xl border border-stone-200">
            <h1 class="text-2xl font-semibold text-stone-800">Halo, Apoteker 👋</h1>
            <p class="text-stone-500 mt-1">{{ now()->format('l, d F Y') }}</p>
            <div class="mt-4 flex gap-3">
                <a href="{{ route('apoteker.obat.index') }}" class="px-4 py-2 bg-stone-100 text-stone-700 rounded-lg hover:bg-stone-200 transition text-sm">💊 Kelola Obat</a>
                <a href="{{ route('apoteker.resep.index') }}" class="px-4 py-2 bg-stone-100 text-stone-700 rounded-lg hover:bg-stone-200 transition text-sm">📋 Verifikasi Resep</a>
            </div>
        </div>

        <!-- Tabel Stok Menipis -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-200 bg-stone-50 flex justify-between items-center">
                <h3 class="font-medium text-stone-800">⚠️ Stok Menipis</h3>
                <a href="{{ route('apoteker.obat.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Lihat semua →</a>
            </div>
            <table class="min-w-full">
                <thead class="bg-stone-50 text-xs text-stone-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Nama Obat</th>
                        <th class="px-6 py-3 text-left">Stok</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($expiringSoon as $obat)
                    <tr>
                        <td class="px-6 py-3 text-sm text-stone-800">{{ $obat->nama_obat }}</td>
                        <td class="px-6 py-3 text-sm font-medium">{{ $obat->stok }}</td>
                        <td class="px-6 py-3">
                            @if($obat->stok == 0)
                                <span class="px-2 py-1 bg-rose-100 text-rose-700 text-xs rounded-full">Habis</span>
                            @elseif($obat->stok < 5)
                                <span class="px-2 py-1 bg-rose-50 text-rose-600 text-xs rounded-full border border-rose-200">Kritis</span>
                            @else
                                <span class="px-2 py-1 bg-amber-50 text-amber-600 text-xs rounded-full border border-amber-200">Rendah</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <a href="{{ route('apoteker.obat.edit', $obat) }}" class="text-xs text-stone-600 hover:text-stone-900 underline">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-stone-500">Semua stok aman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tabel Terlaris -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                <h3 class="font-medium text-stone-800">🔥 Obat Terlaris</h3>
            </div>
            <table class="min-w-full">
                <thead class="bg-stone-50 text-xs text-stone-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Nama Obat</th>
                        <th class="px-6 py-3 text-left">Terjual</th>
                        <th class="px-6 py-3 text-left">Pendapatan</th>
                        <th class="px-6 py-3 text-left">Trend</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($stockMovement as $item)
                    <tr>
                        <td class="px-6 py-3 text-sm text-stone-800">{{ $item->nama_obat }}</td>
                        <td class="px-6 py-3 text-sm">{{ number_format($item->terjual_bulan_ini) }} pcs</td>
                        <td class="px-6 py-3 text-sm font-medium text-emerald-600">Rp {{ number_format($item->terjual_bulan_ini * ($item->harga_jual ?? 25000), 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            @if($item->trend_percentage > 0)
                                <span class="text-emerald-600 text-xs flex items-center">▲ {{ number_format($item->trend_percentage, 0) }}%</span>
                            @elseif($item->trend_percentage < 0)
                                <span class="text-rose-600 text-xs flex items-center">▼ {{ number_format(abs($item->trend_percentage), 0) }}%</span>
                            @else
                                <span class="text-stone-400 text-xs">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-stone-500">Belum ada data.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sidebar Stats (Kanan) -->
    <div class="lg:w-80 space-y-6">
        <!-- Profile Ringkasan -->
        <div class="bg-white p-6 rounded-2xl border border-stone-200 text-center">
            <div class="w-20 h-20 bg-stone-200 rounded-full mx-auto flex items-center justify-center text-3xl">
                👨‍⚕️
            </div>
            <h3 class="mt-3 font-semibold text-stone-800">Apoteker</h3>
            <p class="text-xs text-stone-500">Online</p>
        </div>

        <!-- Statistik Cepat -->
        <div class="bg-white p-6 rounded-2xl border border-stone-200">
            <h4 class="text-sm font-medium text-stone-700 mb-4">📈 Statistik Cepat</h4>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-stone-600">Total Obat</span>
                    <span class="font-semibold text-stone-800">{{ $stats['total_obat'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-600">Habis</span>
                    <span class="font-semibold text-rose-600">{{ $stats['obat_habis'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-600">Stok Rendah</span>
                    <span class="font-semibold text-amber-600">{{ $stats['obat_stok_rendah'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-600">Stok Aman</span>
                    <span class="font-semibold text-emerald-600">{{ $stats['obat_stok_aman'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-600">Jenis Obat</span>
                    <span class="font-semibold text-stone-800">{{ $stats['jenis_obat'] }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-600">Pembelian</span>
                    <span class="font-semibold text-stone-800">{{ $stats['pembelian_bulan_ini'] }}</span>
                </div>
            </div>
        </div>

        <!-- Tips / Info -->
        <div class="bg-stone-50 p-5 rounded-2xl border border-stone-200">
            <h4 class="text-sm font-medium text-stone-700 mb-2">💡 Tips</h4>
            <p class="text-xs text-stone-600 leading-relaxed">
                Periksa stok obat yang menipis secara berkala. Segera lakukan pemesanan untuk menghindari kekosongan.
            </p>
        </div>
    </div>
</div>
@endsection