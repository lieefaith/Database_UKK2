@extends('layouts.dashboard')

@section('title', 'Manajemen Pengiriman')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Manajemen Pengiriman</h1>
                <p class="mt-1 text-stone-600 text-sm">Pantau dan update status pengiriman pesanan Apotekita</p>
            </div>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-stone-600">Total:</span>
                <span class="font-medium text-stone-900 bg-stone-100 px-3 py-1.5 rounded-lg">{{ $pengiriman->total() }} pengiriman</span>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">No. Invoice</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Pelanggan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Tanggal Kirim</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Kurir</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($pengiriman as $item)
                            <tr class="group hover:bg-stone-50 transition-colors duration-150">
                                <!-- Invoice -->
                                <td class="px-6 py-4">
                                    <span class="text-sm font-mono font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                        {{ $item->no_invoice }}
                                    </span>
                                </td>
                                
                                <!-- Customer -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-stone-200 rounded-full flex items-center justify-center flex-shrink-0 group-hover:bg-stone-300 transition-colors">
                                            <span class="text-sm font-semibold text-stone-700">
                                                {{ strtoupper(substr($item->penjualan->pelanggan->nama_pelanggan ?? 'P', 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                                {{ $item->penjualan->pelanggan->nama_pelanggan ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Date -->
                                <td class="px-6 py-4">
                                    <span class="text-sm text-stone-600">
                                        {{ date('d M Y', strtotime($item->tgl_kirim)) }}
                                    </span>
                                </td>
                                
                                <!-- Status Badge -->
                                <td class="px-6 py-4">
                                    @if ($item->status_kirim == 'Tiba di Tujuan')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span>
                                            Tiba di Tujuan
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-2"></span>
                                            Sedang Dikirim
                                        </span>
                                    @endif
                                </td>
                                
                                <!-- Courier -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-stone-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <svg class="w-4 h-4 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-stone-900">{{ $item->nama_kurir }}</p>
                                            <p class="text-xs text-stone-500">{{ $item->telpon_kurir }}</p>
                                        </div>
                                    </div>
                                </td>
                                
                                <!-- Action -->
                                <td class="px-6 py-4">
                                    <a href="{{ route('karyawan.pengiriman.edit', $item) }}" 
                                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-stone-700 bg-stone-100 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-colors">
                                        Update Status
                                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <p class="text-stone-900 font-medium">Belum ada data pengiriman</p>
                                    <p class="text-stone-500 text-sm mt-1">Pengiriman akan muncul setelah pesanan diproses</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($pengiriman->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                {{ $pengiriman->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection