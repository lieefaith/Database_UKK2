@extends('layouts.dashboard')

@section('title', 'Manajemen Transaksi - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Transaksi</h1>
            <p class="text-gray-600">Kelola semua transaksi penjualan</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Total Transaksi</div>
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_transaksi'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Penjualan Hari Ini</div>
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['penjualan_hari_ini'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Menunggu Diproses</div>
            <div class="text-2xl font-bold text-yellow-600">{{ number_format($stats['menunggu_diproses'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Total Pendapatan</div>
            <div class="text-2xl font-bold text-purple-600">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <form action="{{ route('admin.transaksi.index') }}" method="GET" class="space-y-4 md:space-y-0 md:flex md:items-center md:space-x-4">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date"
                           value="{{ request('start_date') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                    <input type="date" name="end_date"
                           value="{{ request('end_date') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        <option value="">Semua Status</option>
                        <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="Menunggu Kurir" {{ request('status') == 'Menunggu Kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                        <option value="Dibatalkan Pembeli" {{ request('status') == 'Dibatalkan Pembeli' ? 'selected' : '' }}>Dibatalkan Pembeli</option>
                        <option value="Dibatalkan Penjual" {{ request('status') == 'Dibatalkan Penjual' ? 'selected' : '' }}>Dibatalkan Penjual</option>
                        <option value="Bermasalah" {{ request('status') == 'Bermasalah' ? 'selected' : '' }}>Bermasalah</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
            </div>
            <div class="flex space-x-3">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Filter
                </button>
                <a href="{{ route('admin.transaksi.index') }}"
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($transaksi as $trans)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">INV-{{ str_pad($trans->id, 6, '0', STR_PAD_LEFT) }}</div>
                            <div class="text-sm text-gray-500">{{ $trans->metodeBayar->metode_pembayaran ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $trans->pelanggan->nama_pelanggan ?? 'Walk-in' }}</div>
                            <div class="text-sm text-gray-500">{{ $trans->pelanggan->no_telp ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $trans->tgl_penjualan->format('d M Y') }}</div>
                            <div class="text-sm text-gray-500">{{ $trans->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">3 produk</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">Rp {{ number_format($trans->total_bayar, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColors = [
                                    'Menunggu Konfirmasi' => 'bg-yellow-100 text-yellow-800',
                                    'Diproses' => 'bg-blue-100 text-blue-800',
                                    'Menunggu Kurir' => 'bg-purple-100 text-purple-800',
                                    'Dibatalkan Pembeli' => 'bg-red-100 text-red-800',
                                    'Dibatalkan Penjual' => 'bg-red-100 text-red-800',
                                    'Bermasalah' => 'bg-orange-100 text-orange-800',
                                    'Selesai' => 'bg-green-100 text-green-800',
                                ];
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$trans->status_order] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $trans->status_order }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.transaksi.show', $trans->id) }}"
                               class="text-blue-600 hover:text-blue-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $transaksi->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush
