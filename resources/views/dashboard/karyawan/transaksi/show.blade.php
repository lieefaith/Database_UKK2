@extends('layouts.dashboard')

@section('title', 'Detail Pesanan')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-stone-200">
            <div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('karyawan.transaksi.index') }}" 
                       class="p-2 text-stone-400 hover:text-stone-700 hover:bg-stone-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Detail Pesanan</h1>
                        <p class="mt-1 text-stone-600 text-sm font-mono">INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-sm text-stone-600">Status:</span>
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
                    $config = $statusConfig[$transaksi->status_order] ?? ['bg' => 'bg-stone-100', 'text' => 'text-stone-700', 'border' => 'border-stone-200'];
                @endphp
                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-medium {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }}">
                    <span class="w-2 h-2 rounded-full {{ str_replace('bg-', 'bg-', $config['bg']) }} bg-current mr-2 opacity-60"></span>
                    {{ $transaksi->status_order }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Items Table -->
                <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:border-stone-300 transition-colors duration-300">
                    <div class="px-6 py-4 border-b border-stone-200 bg-stone-50">
                        <h3 class="text-sm font-semibold text-stone-900">Daftar Item</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200">
                            <thead class="bg-stone-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">Produk</th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Harga</th>
                                    <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wide text-stone-500">Qty</th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wide text-stone-500">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                @foreach($transaksi->detailPenjualan as $detail)
                                <tr class="group hover:bg-stone-50 transition-colors duration-150">
                                    <td class="px-6 py-4">
                                        <div>
                                            <p class="text-sm font-medium text-stone-900 group-hover:text-stone-700 transition-colors">
                                                {{ $detail->obat->nama_obat }}
                                            </p>
                                            <p class="text-xs text-stone-500 mt-0.5">{{ $detail->obat->jenis->jenis ?? '' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-sm text-stone-600">Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 bg-stone-100 rounded-lg text-sm font-medium text-stone-900">
                                            {{ $detail->jumlah_beli }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-sm font-semibold text-stone-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-stone-50">
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-stone-600">Subtotal</td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-stone-900">
                                        Rp {{ number_format($transaksi->detailPenjualan->sum('subtotal'), 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-stone-600">Ongkos Kirim</td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-stone-900">
                                        Rp {{ number_format($transaksi->ongkos_kirim, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-6 py-4 text-right text-sm font-medium text-stone-600">Biaya Aplikasi</td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-stone-900">
                                        Rp {{ number_format($transaksi->biaya_app, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr class="bg-stone-900">
                                    <td colspan="3" class="px-6 py-5 text-right text-base font-bold text-white">TOTAL BAYAR</td>
                                    <td class="px-6 py-5 text-right text-base font-bold text-white">
                                        Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Customer & Shipping Info -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6 hover:border-stone-300 transition-colors duration-300">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Informasi Pelanggan & Pengiriman</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Customer -->
                        <div class="p-4 bg-stone-50 rounded-xl border border-stone-200">
                            <h4 class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-3">Pelanggan</h4>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-sm font-medium text-stone-900">{{ $transaksi->pelanggan->nama_pelanggan }}</p>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-stone-600">
                                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    {{ $transaksi->pelanggan->email }}
                                </div>
                                @if($transaksi->pelanggan->no_telepon)
                                <div class="flex items-center gap-2 text-sm text-stone-600">
                                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    {{ $transaksi->pelanggan->no_telepon }}
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Shipping -->
                        <div class="p-4 bg-stone-50 rounded-xl border border-stone-200">
                            <h4 class="text-xs font-semibold uppercase tracking-wide text-stone-500 mb-3">Pengiriman</h4>
                            <div class="space-y-2">
                                <div>
                                    <p class="text-sm font-medium text-stone-900">
                                        {{ $transaksi->jenisPengiriman->nama_ekspedisi }}
                                    </p>
                                    <p class="text-xs text-stone-500 capitalize">{{ $transaksi->jenisPengiriman->jenis }}</p>
                                </div>
                                @php
                                    $alamat = $transaksi->pengiriman->keterangan ?? $transaksi->pelanggan->alamat ?? '-';
                                    $alamat = str_replace('Alamat: ', '', $alamat);
                                @endphp
                                <div class="flex items-start gap-2 text-sm text-stone-600">
                                    <svg class="w-4 h-4 text-stone-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="line-clamp-2">{{ $alamat }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Manager -->
            <div class="space-y-6">
                @php
                    $finalStatuses = ['Selesai', 'Bermasalah', 'Dibatalkan Pembeli', 'Dibatalkan Penjual'];
                    $isFinalStatus = in_array($transaksi->status_order, $finalStatuses);
                @endphp

                <div class="bg-white rounded-2xl border border-stone-200 p-6 hover:border-stone-300 transition-colors duration-300 sticky top-24">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Update Status</h3>
                    </div>
                    
                    @if($isFinalStatus)
                        <!-- Final Status State -->
                        <div class="p-4 bg-stone-50 rounded-xl border border-stone-200">
                            <div class="flex items-start gap-3 mb-4">
                                <svg class="w-5 h-5 text-stone-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <p class="text-sm text-stone-700">
                                    <span class="font-medium">Status Final:</span> Transaksi sudah selesai dan tidak dapat diubah.
                                </p>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Status Saat Ini</label>
                                    <div class="px-3 py-2.5 bg-white rounded-lg text-sm font-medium text-stone-900 border border-stone-200">
                                        {{ $transaksi->status_order }}
                                    </div>
                                </div>
                                @if($transaksi->keterangan_status)
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Catatan</label>
                                    <div class="px-3 py-2.5 bg-white rounded-lg text-sm text-stone-600 border border-stone-200">
                                        {{ $transaksi->keterangan_status }}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    @else
                    <!-- Editable Status Form -->
                    <form action="{{ route('karyawan.transaksi.update-status', $transaksi) }}" method="POST" class="space-y-5">
                        @csrf
                        @method('PUT')
                        
                        <!-- Current Status -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Status Saat Ini</label>
                            <div class="px-3 py-2.5 bg-stone-100 rounded-lg text-sm font-medium text-stone-700 border border-stone-200">
                                {{ $transaksi->status_order }}
                            </div>
                        </div>

                        <!-- New Status -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Update Status Ke</label>
                            <div class="relative">
                                <select name="status_order" class="w-full px-4 py-2.5 border border-stone-300 rounded-xl text-stone-900 appearance-none focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all bg-white cursor-pointer">
                                    <option value="Menunggu Konfirmasi" {{ $transaksi->status_order == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                                    <option value="Diproses" {{ $transaksi->status_order == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="Menunggu Kurir" {{ $transaksi->status_order == 'Menunggu Kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                                    <option value="Dibatalkan Penjual" {{ $transaksi->status_order == 'Dibatalkan Penjual' ? 'selected' : '' }}>Dibatalkan Penjual</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-stone-500 mb-1.5">Catatan Status <span class="text-stone-400 font-normal">(Opsional)</span></label>
                            <textarea name="keterangan_status" rows="3" 
                                      class="w-full px-4 py-2.5 border border-stone-300 rounded-xl text-stone-900 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:border-transparent transition-all resize-none text-sm"
                                      placeholder="Contoh: Barang sedang disiapkan, akan dikirim sore ini...">{{ $transaksi->keterangan_status }}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full py-3 px-4 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200 flex items-center justify-center gap-2">
                            <span>Simpan Perubahan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </form>
                    @endif
                </div>

                <!-- Order Timeline (Optional Visual) -->
                <div class="bg-white rounded-2xl border border-stone-200 p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900 uppercase tracking-wide">Waktu Pesanan</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-stone-900"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-stone-900">Dibuat</p>
                                <p class="text-xs text-stone-500">{{ $transaksi->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-stone-300"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-stone-900">Terakhir Update</p>
                                <p class="text-xs text-stone-500">{{ $transaksi->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection