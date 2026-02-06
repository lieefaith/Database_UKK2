@extends('layouts.dashboard')

@section('title', 'Daftar Pembelian - Admin')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Riwayat Pembelian</h1>
                <p class="text-gray-600">History purchase order ke distributor</p>
            </div>
            <a href="{{ route('admin.pembelian.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat PO Baru
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No Nota</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Distributor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Bayar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($pembelian as $item)
                        <tr>
                            <td class="px-6 py-4 font-medium text-blue-600">
                                <a href="{{ route('admin.pembelian.show', $item) }}">{{ $item->nonota }}</a>
                            </td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($item->tgl_pembelian)->format('d M Y') }}</td>
                            <td class="px-6 py-4">{{ $item->distributor->nama_distributor }}</td>
                            <td class="px-6 py-4">{{ $item->detail_pembelian_count }} Item</td>
                            <td class="px-6 py-4 font-semibold text-gray-900">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 flex space-x-2">
                                <a href="{{ route('admin.pembelian.show', $item) }}" class="text-blue-600 hover:text-blue-900">Detail</a>
                                {{-- Delete button removed to prevent data deletion --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data pembelian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $pembelian->links() }}
            </div>
        </div>
    </div>
@endsection
