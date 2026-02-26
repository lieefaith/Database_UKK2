@extends('layouts.dashboard')

@section('title', 'Kelola Pesanan (Online)')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Kelola Pesanan (Online)</h1>
                <p class="mt-1 text-stone-600 text-sm">Daftar pesanan dari pelanggan online Apotekita</p>
            </div>
            <div class="flex items-center gap-2 text-sm">
                <span class="text-stone-600">Total:</span>
                <span class="font-medium text-stone-900 bg-stone-100 px-3 py-1.5 rounded-lg">{{ $transaksi->total() }} pesanan</span>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="bg-white rounded-2xl border border-stone-200 p-5 hover:border-stone-300 transition-colors duration-300">
            <form method="GET" action="{{ route('karyawan.transaksi.index') }}" class="flex flex-col md:flex-row md:items-end gap-4">
                <div class="flex-1">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-2">Filter Status</label>
                    <div class="relative">
                        <select name="status" class="w-full px-4 py-3 border border-stone-300 rounded-xl text-stone-900 appearance-none focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Menunggu Kurir" {{ request('status') == 'Menunggu Kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Dibatalkan Pembeli" {{ request('status') == 'Dibatalkan Pembeli' ? 'selected' : '' }}>Dibatalkan Pembeli</option>
                            <option value="Dibatalkan Penjual" {{ request('status') == 'Dibatalkan Penjual' ? 'selected' : '' }}>Dibatalkan Penjual</option>
                            <option value="Bermasalah" {{ request('status') == 'Bermasalah' ? 'selected' : '' }}>Bermasalah</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="px-5 py-3 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Filter
                    </button>
                    @if(request('status'))
                    <a href="{{ route('karyawan.transaksi.index') }}" class="px-5 py-3 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 hover:text-stone-900 transition-all duration-200">
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">No. Invoice</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Pelanggan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Pengiriman</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse($transaksi as $item)
                        <tr class="group hover:bg-stone-50 transition-colors duration-150">
                            <!-- Invoice -->
                            <td class="px-6 py-4">
                                <span class="text-sm font-mono font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                    INV-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            
                            <!-- Customer -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-stone-200 rounded-full flex items-center justify-center flex-shrink-0 group-hover:bg-stone-300 transition-colors">
                                        <span class="text-sm font-semibold text-stone-700">
                                            {{ strtoupper(substr($item->pelanggan->nama_pelanggan ?? 'W', 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                            {{ $item->pelanggan->nama_pelanggan ?? 'Walk-in' }}
                                        </p>
                                        <p class="text-xs text-stone-500">{{ $item->pelanggan->email ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Date -->
                            <td class="px-6 py-4">
                                <p class="text-sm text-stone-900">{{ $item->tgl_penjualan->format('d M Y') }}</p>
                                <p class="text-xs text-stone-500">{{ $item->created_at->format('H:i') }}</p>
                            </td>
                            
                            <!-- Shipping -->
                            <td class="px-6 py-4">
                                @if($item->jenisPengiriman)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-stone-100 text-stone-700 border border-stone-200">
                                        {{ $item->jenisPengiriman->nama_ekspedisi }}
                                        <span class="mx-1.5 text-stone-400">•</span>
                                        <span class="capitalize">{{ $item->jenisPengiriman->jenis }}</span>
                                    </span>
                                @else
                                    <span class="text-sm text-stone-400">-</span>
                                @endif
                            </td>
                            
                            <!-- Status Badge -->
                            <td class="px-6 py-4">
                                @php
                                    $statusConfig = [
                                        'Menunggu Konfirmasi' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200'],
                                        'Diproses' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
                                        'Menunggu Kurir' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200'],
                                        'Dikirim' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200'],
                                        'Selesai' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200'],
                                        'Dibatalkan Pembeli' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200'],
                                        'Dibatalkan Penjual' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200'],
                                        'Bermasalah' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200'],
                                    ];
                                    $config = $statusConfig[$item->status_order] ?? ['bg' => 'bg-stone-100', 'text' => 'text-stone-700', 'border' => 'border-stone-200'];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ str_replace('bg-', 'bg-', $config['bg']) }} bg-current mr-2 opacity-60"></span>
                                    {{ $item->status_order }}
                                </span>
                            </td>
                            
                            <!-- Action -->
                            <td class="px-6 py-4">
                                <a href="{{ route('karyawan.transaksi.show', $item) }}" 
                                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-stone-700 bg-stone-100 rounded-lg hover:bg-indigo-100 hover:text-indigo-700 transition-colors">
                                    Detail & Update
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
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <p class="text-stone-900 font-medium">Belum ada pesanan online</p>
                                <p class="text-stone-500 text-sm mt-1">Pesanan akan muncul setelah pelanggan melakukan pemesanan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($transaksi->hasPages())
            <div class="px-6 py-4 border-t border-stone-200 bg-stone-50">
                {{ $transaksi->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection