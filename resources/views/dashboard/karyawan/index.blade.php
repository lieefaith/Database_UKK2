@extends('layouts.dashboard')

@section('title', 'Dashboard Karyawan')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Karyawan</h1>
                <p class="text-gray-600">Manajemen pengiriman dan pelanggan</p>
            </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Pengiriman Hari Ini</div>
                <div class="text-2xl font-bold text-gray-900">{{ $stats['pengiriman_hari_ini'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Sedang Dikirim</div>
                <div class="text-2xl font-bold text-blue-600">{{ $stats['pengiriman_sedang_dikirim'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Tiba di Tujuan</div>
                <div class="text-2xl font-bold text-green-600">{{ $stats['pengiriman_selesai'] }}</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-200">
                <div class="text-sm text-gray-600">Total Pelanggan</div>
                <div class="text-2xl font-bold text-purple-600">{{ $stats['total_pelanggan'] }}</div>
            </div>
        </div>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Pengiriman Hari Ini -->
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Pengiriman Hari Ini</h3>
                    <p class="text-sm text-gray-600">Jadwal pengiriman {{ date('d M Y') }}</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No. Invoice</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($todayDeliveries as $delivery)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $delivery->no_invoice }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $delivery->penjualan->pelanggan->nama_pelanggan ?? 'Guest' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($delivery->status_kirim == 'Tiba di Tujuan')
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Tiba di Tujuan</span>
                                    @elseif($delivery->status_kirim == 'Sedang dikirim')
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Sedang dikirim</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">{{ $delivery->status_kirim }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button class="text-sm bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg">
                                        Update
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    Tidak ada pengiriman hari ini
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Status Pengiriman -->
            <div class="bg-white rounded-xl border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Status Pengiriman</h3>
                    <p class="text-sm text-gray-600">Distribusi status pengiriman</p>
                </div>
                <div class="p-6">
                    @forelse($deliveryStatus as $status)
                    <div class="mb-4">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700">
                                @if($status->status_kirim == 'Sedang dikirim')
                                    Sedang Dikirim
                                @elseif($status->status_kirim == 'Tiba di Tujuan')
                                    Tiba di Tujuan
                                @else
                                    {{ $status->status_kirim }}
                                @endif
                            </span>
                            <span class="font-semibold">{{ $status->total }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                                $totalDeliveries = $deliveryStatus->sum('total');
                                $percentage = $totalDeliveries > 0 ? ($status->total / $totalDeliveries) * 100 : 0;
                            @endphp
                            <div class="h-2 rounded-full
                                @if($status->status_kirim == 'Tiba di Tujuan') bg-green-500
                                @elseif($status->status_kirim == 'Sedang dikirim') bg-blue-500
                                @else bg-gray-500 @endif"
                                style="width: {{ $percentage }}%">
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-gray-500 py-8">
                        Belum ada data pengiriman
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Pelanggan Terbaru -->
        <div class="bg-white rounded-xl border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Pelanggan Terbaru</h3>
                <p class="text-sm text-gray-600">Pelanggan yang baru mendaftar</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentCustomers as $customer)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $customer->nama_pelanggan }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $customer->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $customer->no_telp ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-500">{{ $customer->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($customer->penjualan_count > 0)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">{{ $customer->penjualan_count }} transaksi</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Belum transaksi</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Belum ada pelanggan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
