@extends('layouts.dashboard')

@section('title', 'Manajemen Pengiriman')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Pengiriman</h1>
                <p class="text-gray-600">Pantau dan update status pengiriman pesanan</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Invoice</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Kirim</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kurir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($pengiriman as $item)
                        <tr>
                            <td class="px-6 py-4 font-medium">{{ $item->no_invoice }}</td>
                            <td class="px-6 py-4">{{ $item->penjualan->pelanggan->nama_pelanggan ?? '-' }}</td>
                            <td class="px-6 py-4">{{ date('d/m/Y', strtotime($item->tgl_kirim)) }}</td>
                            <td class="px-6 py-4">
                                @if ($item->status_kirim == 'Tiba di Tujuan')
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Tiba di Tujuan</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Sedang Dikirim</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium">{{ $item->nama_kurir }}</div>
                                <div class="text-xs text-gray-500">{{ $item->telpon_kurir }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('karyawan.pengiriman.edit', $item) }}" class="text-blue-600 hover:text-blue-900">Update Status</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data pengiriman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $pengiriman->links() }}
            </div>
        </div>
    </div>
@endsection
