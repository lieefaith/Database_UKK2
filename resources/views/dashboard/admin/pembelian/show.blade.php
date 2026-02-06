@extends('layouts.dashboard')

@section('title', 'Detail Pembelian - Admin')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Detail Purchase Order</h1>
                <p class="text-gray-600">Nomor Nota: {{ $pembelian->nonota }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.pembelian.index') }}"
                    class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
                <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Invoice
                </button>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <!-- Invoice Header -->
            <div class="p-6 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Info Distributor</h3>
                        <div class="font-medium text-gray-900">{{ $pembelian->distributor->nama_distributor }}</div>
                        <div class="text-sm text-gray-600 mt-1">{{ $pembelian->distributor->alamat }}</div>
                        <div class="text-sm text-gray-600">{{ $pembelian->distributor->telepon }}</div>
                    </div>
                    <div class="md:text-right">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Info Pembelian</h3>
                        <div class="text-sm text-gray-600">
                            <span class="block">Tanggal: {{ \Carbon\Carbon::parse($pembelian->tgl_pembelian)->format('d F Y') }}</span>
                            <span class="block mt-1">Status Pembayaran: <span class="bg-green-100 text-green-800 text-xs px-2 py-0.5 rounded-full">Lunas</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Barang</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Harga Satuan</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($pembelian->detail_pembelian as $index => $detail)
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $detail->obat->nama_obat }}</div>
                                <div class="text-xs text-gray-500">{{ $detail->obat->jenis->jenis ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 text-right">Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 text-right">{{ $detail->jumlah_beli }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 text-right">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-right text-sm font-bold text-gray-900">Total Pembayaran</td>
                            <td class="px-6 py-4 text-right text-lg font-bold text-blue-600">Rp {{ number_format($pembelian->total_bayar, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        Pastikan barang yang diterima sesuai dengan nota ini. Jika ada ketidaksesuaian, silakan hubungi distributor terkait.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
