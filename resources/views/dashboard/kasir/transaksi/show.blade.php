@extends('layouts.dashboard')

@section('title', 'Detail Transaksi - Kasir')

@section('content')
<div class="space-y-6">
    <!-- Header dengan Status Badge -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('kasir.transaksi.index') }}" 
               class="w-9 h-9 flex items-center justify-center border border-stone-200 rounded-lg text-stone-500 hover:bg-stone-50 hover:text-stone-700 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                    <h1 class="text-2xl font-semibold text-stone-900 tracking-tight">Detail Transaksi</h1>
                </div>
                <p class="mt-1 text-stone-500 text-sm flex items-center gap-2">
                    <span>Invoice: <span class="font-medium text-stone-700">INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</span></span>
                    <span class="w-1 h-1 bg-stone-300 rounded-full"></span>
                    <span>{{ $transaksi->created_at->format('d M Y H:i') }}</span>
                </p>
            </div>
        </div>
        
        <div class="flex items-center gap-2">
            <!-- Status Badge Large -->
            @if($transaksi->status_order == 'Selesai')
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full mr-2"></span>
                    Selesai
                </span>
            @elseif($transaksi->status_order == 'Menunggu Konfirmasi')
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-2 h-2 bg-amber-500 rounded-full mr-2"></span>
                    Menunggu Konfirmasi
                </span>
            @elseif(str_contains($transaksi->status_order, 'Dibatalkan'))
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-rose-50 text-rose-700 border border-rose-200">
                    <span class="w-2 h-2 bg-rose-500 rounded-full mr-2"></span>
                    Dibatalkan
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-stone-100 text-stone-700 border border-stone-200">
                    {{ $transaksi->status_order }}
                </span>
            @endif
            
            <!-- Print Button -->
            <a href="{{ route('kasir.pos.print', $transaksi) }}" 
               class="inline-flex items-center px-4 py-2 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 transition-all shadow-sm group">
                <svg class="w-4 h-4 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Struk
            </a>
        </div>
    </div>

    <!-- Summary Cards - 3 Column Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Informasi Transaksi -->
        <div class="bg-white rounded-xl border border-stone-200 p-5 hover:border-stone-400 transition-all group">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-stone-400 mb-1">Informasi Transaksi</p>
                    <div class="space-y-2 mt-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-stone-500">No. Invoice</span>
                            <span class="font-medium text-stone-800">INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-stone-500">Tanggal</span>
                            <span class="font-medium text-stone-800">{{ $transaksi->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-stone-500">Waktu</span>
                            <span class="font-medium text-stone-800">{{ $transaksi->created_at->format('H:i') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-stone-500">Kasir</span>
                            <span class="font-medium text-stone-800">{{ Auth::user()->name }}</span>
                        </div>
                    </div>
                </div>
                <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center group-hover:bg-stone-200 transition-colors">
                    <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Informasi Pembayaran -->
        <div class="bg-white rounded-xl border border-stone-200 p-5 hover:border-stone-400 transition-all group">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-stone-400 mb-1">Metode Pembayaran</p>
                    <div class="mt-3">
                        <div class="flex items-center gap-2 mb-3">
                            @if($transaksi->metodeBayar && $transaksi->metodeBayar->metode_pembayaran == 'Tunai')
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </div>
                                <span class="font-medium text-stone-800">{{ $transaksi->metodeBayar->metode_pembayaran }}</span>
                            @else
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-stone-800">{{ $transaksi->metodeBayar->metode_pembayaran ?? 'Tunai' }}</span>
                            @endif
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-stone-500">Total Item</span>
                                <span class="font-medium text-stone-800">{{ $transaksi->detailPenjualan->count() }} jenis</span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-stone-500">Total Qty</span>
                                <span class="font-medium text-stone-800">{{ $transaksi->detailPenjualan->sum('jumlah_beli') }} pcs</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center group-hover:bg-stone-200 transition-colors">
                    <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Ringkasan Pembayaran -->
        <div class="bg-gradient-to-br from-stone-800 to-stone-900 rounded-xl p-5 text-white shadow-md hover:shadow-lg transition-all">
            <p class="text-xs font-medium uppercase tracking-wider text-stone-300 mb-1">Ringkasan Pembayaran</p>
            <div class="space-y-2 mt-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-stone-300">Subtotal</span>
                    <span class="font-medium text-white">Rp {{ number_format($transaksi->detailPenjualan->sum('subtotal'), 0, ',', '.') }}</span>
                </div>
                
                @if($transaksi->biaya_app > 0)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-stone-300">Biaya Aplikasi</span>
                    <span class="font-medium text-white">Rp {{ number_format($transaksi->biaya_app, 0, ',', '.') }}</span>
                </div>
                @endif
                
                @if($transaksi->ongkos_kirim > 0)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-stone-300">Ongkos Kirim</span>
                    <span class="font-medium text-white">Rp {{ number_format($transaksi->ongkos_kirim, 0, ',', '.') }}</span>
                </div>
                @endif
                
                @if($transaksi->diskon > 0)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-stone-300">Diskon</span>
                    <span class="font-medium text-emerald-300">- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                </div>
                @endif
                
                <div class="flex items-center justify-between text-base font-bold border-t border-stone-600 pt-2 mt-2">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Info (if available) -->
    @if($transaksi->pelanggan)
    <div class="bg-white rounded-xl border border-stone-200 p-5">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-stone-400">Informasi Pelanggan</p>
                    <h3 class="font-semibold text-stone-800 mt-0.5">{{ $transaksi->pelanggan->nama_pelanggan }}</h3>
                    <div class="flex items-center gap-3 mt-1 text-xs text-stone-500">
                        @if($transaksi->pelanggan->no_telepon)
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            {{ $transaksi->pelanggan->no_telepon }}
                        </span>
                        @endif
                        @if($transaksi->pelanggan->email)
                        <span class="flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ $transaksi->pelanggan->email }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Items List -->
    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 bg-stone-50/50 flex justify-between items-center">
            <div>
                <h3 class="font-semibold text-stone-800 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                    Daftar Item
                </h3>
                <p class="text-xs text-stone-500 mt-0.5">{{ $transaksi->detailPenjualan->count() }} jenis obat yang dibeli</p>
            </div>
            <span class="text-xs bg-white px-3 py-1.5 rounded-full border border-stone-200 text-stone-600">
                Total: {{ $transaksi->detailPenjualan->sum('jumlah_beli') }} pcs
            </span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Nama Obat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Harga Satuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-stone-500 uppercase tracking-wider text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-stone-200">
                    @foreach($transaksi->detailPenjualan as $item)
                    <tr class="group hover:bg-stone-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-stone-100 rounded-lg flex items-center justify-center group-hover:bg-stone-200 transition-colors">
                                    <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-stone-800">{{ $item->obat->nama_obat ?? 'Obat' }}</span>
                                    @if($item->obat && $item->obat->kekuatan)
                                    <span class="text-xs text-stone-400 ml-2">{{ $item->obat->kekuatan }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 text-xs rounded-full bg-stone-100 text-stone-700 border border-stone-200">
                                {{ $item->obat->jenis->jenis ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-stone-600">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-medium text-stone-800">{{ $item->jumlah_beli }}</span>
                            <span class="text-xs text-stone-400 ml-1">pcs</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-sm font-semibold text-emerald-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-stone-50 border-t border-stone-200">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-right text-sm font-medium text-stone-600">Total Belanja</td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-base font-bold text-emerald-600">Rp {{ number_format($transaksi->detailPenjualan->sum('subtotal'), 0, ',', '.') }}</span>
                        </td>
                    </tr>
                    
                    @if($transaksi->biaya_app > 0 || $transaksi->ongkos_kirim > 0 || $transaksi->diskon > 0)
                    <tr class="border-t border-stone-200">
                        <td colspan="5" class="px-6 py-3">
                            <div class="flex justify-end">
                                <div class="w-64 space-y-1">
                                    @if($transaksi->biaya_app > 0)
                                    <div class="flex justify-between text-xs">
                                        <span class="text-stone-500">Biaya Aplikasi</span>
                                        <span class="text-stone-700">Rp {{ number_format($transaksi->biaya_app, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                    
                                    @if($transaksi->ongkos_kirim > 0)
                                    <div class="flex justify-between text-xs">
                                        <span class="text-stone-500">Ongkos Kirim</span>
                                        <span class="text-stone-700">Rp {{ number_format($transaksi->ongkos_kirim, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                    
                                    @if($transaksi->diskon > 0)
                                    <div class="flex justify-between text-xs">
                                        <span class="text-stone-500">Diskon</span>
                                        <span class="text-rose-600">- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                    
                                    <div class="flex justify-between text-sm font-bold pt-1 border-t border-stone-200 mt-1">
                                        <span>Total Bayar</span>
                                        <span class="text-emerald-600">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endif
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Cancel Transaction Section -->
    @if($transaksi->status_order == 'Selesai' && $transaksi->created_at->diffInHours(now()) <= 24)
    <div class="bg-white rounded-xl border border-stone-200 p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 bg-rose-100 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-stone-800">Batalkan Transaksi</h3>
                    <p class="text-sm text-stone-500 mt-0.5">Transaksi dapat dibatalkan dalam 24 jam setelah pembayaran. Pembatalan akan mengembalikan stok obat.</p>
                </div>
            </div>
            
            <form action="{{ route('kasir.transaksi.destroy', $transaksi) }}" method="POST" 
                  onsubmit="return confirm('Yakin ingin membatalkan transaksi ini? Stok obat akan dikembalikan.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-rose-600 text-white text-sm font-medium rounded-xl hover:bg-rose-700 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Batalkan Transaksi
                </button>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection