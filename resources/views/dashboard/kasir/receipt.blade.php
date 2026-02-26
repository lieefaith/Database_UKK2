<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Apotekita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body * { visibility: hidden; }
            .receipt, .receipt * { visibility: visible; }
            .receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: none;
                box-shadow: none;
            }
            .no-print { display: none !important; }
            @page { margin: 0; }
            body { margin: 0; padding: 0; }
        }
        /* Smooth transitions for screen view */
        .transition-all { transition-property: all; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 200ms; }
    </style>
</head>
<body class="bg-stone-50 p-4">
    <div class="max-w-md mx-auto">
        <!-- Receipt Container -->
        <div class="receipt bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
            <!-- Header -->
            <div class="text-center mb-6 pb-4 border-b border-stone-200">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <div class="w-8 h-8 bg-stone-900 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <h1 class="text-xl font-semibold text-stone-900 tracking-tight">Apotekita</h1>
                </div>
                <p class="text-stone-600 text-sm">Jl. Apotek No. 123, Kota Bandung</p>
                <p class="text-stone-600 text-sm">Telp: (022) 123-4567</p>
            </div>

            <!-- Receipt Info -->
            <div class="border-t border-b border-stone-200 py-4 mb-4 bg-stone-50 rounded-xl px-4">
                <div class="flex justify-between mb-2 text-sm">
                    <span class="text-stone-600">No. Invoice</span>
                    <span class="font-mono font-medium text-stone-900">INV-{{ str_pad($penjualan->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between mb-2 text-sm">
                    <span class="text-stone-600">Tanggal</span>
                    <span class="font-medium text-stone-900">{{ $penjualan->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-stone-600">Kasir</span>
                    <span class="font-medium text-stone-900">{{ Auth::user()->name ?? 'Kasir' }}</span>
                </div>
            </div>

            <!-- Items List -->
            <div class="mb-6">
                <div class="grid grid-cols-12 gap-2 mb-3 pb-2 border-b border-stone-200">
                    <div class="col-span-6 text-xs font-semibold uppercase tracking-wide text-stone-500">Item</div>
                    <div class="col-span-2 text-xs font-semibold uppercase tracking-wide text-stone-500 text-center">Qty</div>
                    <div class="col-span-2 text-xs font-semibold uppercase tracking-wide text-stone-500 text-right">Harga</div>
                    <div class="col-span-2 text-xs font-semibold uppercase tracking-wide text-stone-500 text-right">Subtotal</div>
                </div>

                @foreach($penjualan->detailPenjualan as $item)
                <div class="grid grid-cols-12 gap-2 mb-3 py-2">
                    <div class="col-span-6">
                        <p class="text-sm font-medium text-stone-900">{{ $item->obat->nama_obat }}</p>
                        <p class="text-xs text-stone-500">{{ $item->obat->jenis->jenis ?? 'Generic' }}</p>
                    </div>
                    <div class="col-span-2 text-center">
                        <span class="inline-flex items-center justify-center w-8 h-6 bg-stone-100 rounded text-xs font-medium text-stone-900">
                            {{ $item->jumlah_beli }}
                        </span>
                    </div>
                    <div class="col-span-2 text-right">
                        <span class="text-sm text-stone-600">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-span-2 text-right">
                        <span class="text-sm font-semibold text-stone-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Totals -->
            <div class="border-t border-stone-200 pt-4 mb-6 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-stone-600">Subtotal</span>
                    <span class="font-medium text-stone-900">Rp {{ number_format($penjualan->detailPenjualan->sum('subtotal'), 0, ',', '.') }}</span>
                </div>
                @if($penjualan->biaya_app > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-stone-600">Biaya Aplikasi</span>
                    <span class="font-medium text-stone-900">Rp {{ number_format($penjualan->biaya_app, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($penjualan->ongkos_kirim > 0)
                <div class="flex justify-between text-sm">
                    <span class="text-stone-600">Ongkos Kirim</span>
                    <span class="font-medium text-stone-900">Rp {{ number_format($penjualan->ongkos_kirim, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between text-base font-bold border-t border-stone-200 pt-4 mt-4">
                    <span class="text-stone-900">TOTAL</span>
                    <span class="text-stone-900">Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="border-t border-stone-200 pt-4 mb-6">
                <div class="flex justify-between mb-3 text-sm">
                    <span class="text-stone-600">Metode Bayar</span>
                    <span class="font-medium text-stone-900">{{ $penjualan->metodeBayar->metode_pembayaran ?? 'Tunai' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-stone-600">Status</span>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-2"></span>
                        LUNAS
                    </span>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center border-t border-stone-200 pt-4">
                <p class="text-sm text-stone-700 font-medium mb-1">Terima kasih telah berbelanja di Apotekita</p>
                <p class="text-xs text-stone-500 mb-3">Barang yang sudah dibeli tidak dapat dikembalikan</p>
                <p class="text-xs text-stone-400">Struk ini sah sebagai bukti pembayaran</p>
                <div class="mt-4 text-[10px] text-stone-400 font-mono">
                    <p>ID: {{ $penjualan->id }} • {{ now()->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3 no-print">
            <button onclick="window.print()"
                    class="group inline-flex items-center justify-center px-6 py-3 bg-stone-900 text-white text-sm font-medium rounded-xl hover:bg-stone-800 focus:outline-none focus:ring-2 focus:ring-stone-900 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Struk
            </button>
            <a href="{{ route('kasir.pos.index') }}"
               class="inline-flex items-center justify-center px-6 py-3 border border-stone-300 text-stone-700 text-sm font-medium rounded-xl hover:bg-stone-50 hover:text-stone-900 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Transaksi Baru
            </a>
        </div>
    </div>

    <script>
        // Auto print on load (optional - can be disabled if needed)
        window.onload = function() {
            setTimeout(() => {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>