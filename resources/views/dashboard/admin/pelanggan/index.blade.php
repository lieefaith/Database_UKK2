@extends('layouts.dashboard')

@section('title', 'Manajemen Pelanggan - Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Pelanggan</h1>
            <p class="text-gray-600">Kelola data pelanggan</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Total Pelanggan</div>
            <div class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_pelanggan'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Aktif Bulan Ini</div>
            <div class="text-2xl font-bold text-green-600">{{ number_format($stats['aktif_bulan_ini'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Registrasi Hari Ini</div>
            <div class="text-2xl font-bold text-blue-600">{{ number_format($stats['registrasi_hari_ini'], 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-200">
            <div class="text-sm text-gray-600">Total Transaksi</div>
            <div class="text-2xl font-bold text-purple-600">{{ number_format($stats['total_transaksi'], 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-xl p-4 border border-gray-200">
        <form action="{{ route('admin.pelanggan.index') }}" method="GET">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari berdasarkan nama pelanggan..."
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Cari
                    </button>
                    @if(request('search'))
                    <a href="{{ route('admin.pelanggan.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                        Reset
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Transaksi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pelanggan as $cust)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                    <span class="text-blue-600 font-semibold">{{ strtoupper(substr($cust->nama_pelanggan, 0, 1)) }}</span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $cust->nama_pelanggan }}</div>
                                    <div class="text-sm text-gray-500">ID: {{ $cust->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $cust->email }}</div>
                            <div class="text-sm text-gray-500">{{ $cust->no_telp }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $cust->kota1 }}</div>
                            <div class="text-sm text-gray-500">{{ $cust->propinsi1 }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $cust->penjualan_count }} transaksi</div>
                            <div class="text-sm text-gray-500">Rp {{ number_format($cust->penjualan_sum_total_bayar ?? 0, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.pelanggan.show', $cust->id) }}"
                                   class="text-blue-600 hover:text-blue-900">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data pelanggan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $pelanggan->links() }}
        </div>
    </div>
</div>
@endsection
