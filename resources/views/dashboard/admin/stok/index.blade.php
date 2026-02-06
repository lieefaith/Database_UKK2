@extends('layouts.dashboard')

@section('title', 'Monitoring Stok - Admin')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Monitoring Stok</h1>
                <p class="text-gray-600">Pantau ketersediaan stok obat</p>
            </div>
            <a href="{{ route('admin.pembelian.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Restock Barang
            </a>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Obat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Distributor</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok Saat Ini</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ketersediaan</th>

                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($obat as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $item->nama_obat }}</div>
                                    <div class="text-sm text-gray-500">{{ $item->kode_obat }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $item->jenis->jenis ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $item->latestDistributor->nama_distributor ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold {{ $item->stok < 10 ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ $item->stok }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $percentage = min(($item->stok / 50) * 100, 100);
                                        $color = $item->stok < 10 ? 'bg-red-500' : ($item->stok < 20 ? 'bg-yellow-500' : 'bg-green-500');
                                        $textColor = $item->stok < 10 ? 'text-red-700' : ($item->stok < 20 ? 'text-yellow-700' : 'text-green-700');
                                        $statusText = $item->stok == 0 ? 'Habis' : ($item->stok < 10 ? 'Stok Rendah' : 'Tersedia');
                                    @endphp
                                    <div class="w-full">
                                        <div class="flex justify-between mb-1">
                                            <span class="text-xs font-medium {{ $textColor }}">{{ $statusText }}</span>
                                            <span class="text-xs font-medium {{ $textColor }}">{{ round($percentage) }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="{{ $color }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data obat</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $obat->links() }}
            </div>
        </div>
    </div>
@endsection
