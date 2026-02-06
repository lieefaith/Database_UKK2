<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Apotek Sehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            .receipt, .receipt * {
                visibility: visible;
            }
            .receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 p-4">
    <div class="max-w-md mx-auto">
        <!-- Receipt Container -->
        <div class="receipt bg-white rounded-lg shadow-lg p-6">
            <!-- Header -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Apotek<span class="text-blue-600">Sehat</span></h1>
                <p class="text-gray-600 text-sm">Jl. Apotek No. 123, Kota Bandung</p>
                <p class="text-gray-600 text-sm">Telp: (022) 123-4567</p>
            </div>

            <!-- Receipt Info -->
            <div class="border-t border-b border-gray-200 py-4 mb-4">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">No. Invoice:</span>
                    <span class="font-semibold">INV-{{ str_pad($penjualan->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Tanggal:</span>
                    <span class="font-semibold">{{ $penjualan->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Kasir:</span>
                    <span class="font-semibold">{{ Auth::user()->name ?? 'Kasir' }}</span>
                </div>
            </div>

            <!-- Items List -->
            <div class="mb-6">
                <div class="grid grid-cols-12 gap-2 mb-2 pb-2 border-b border-gray-200">
                    <div class="col-span-6 text-sm font-semibold text-gray-700">Item</div>
                    <div class="col-span-2 text-sm font-semibold text-gray-700 text-center">Qty</div>
                    <div class="col-span-2 text-sm font-semibold text-gray-700 text-right">Harga</div>
                    <div class="col-span-2 text-sm font-semibold text-gray-700 text-right">Subtotal</div>
                </div>

                @foreach($penjualan->detailPenjualan as $item)
                <div class="grid grid-cols-12 gap-2 mb-2">
                    <div class="col-span-6 text-sm text-gray-800">{{ $item->obat->nama_obat }}</div>
                    <div class="col-span-2 text-sm text-gray-600 text-center">{{ $item->jumlah_beli }}</div>
                    <div class="col-span-2 text-sm text-gray-600 text-right">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</div>
                    <div class="col-span-2 text-sm text-gray-800 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>

            <!-- Totals -->
            <div class="border-t border-gray-200 pt-4 mb-6">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-semibold">Rp {{ number_format($penjualan->detailPenjualan->sum('subtotal'), 0, ',', '.') }}</span>
                </div>
                @if($penjualan->biaya_app > 0)
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Biaya Aplikasi:</span>
                    <span class="font-semibold">Rp {{ number_format($penjualan->biaya_app, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($penjualan->ongkos_kirim > 0)
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Ongkos Kirim:</span>
                    <span class="font-semibold">Rp {{ number_format($penjualan->ongkos_kirim, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between text-lg font-bold border-t border-gray-300 pt-3 mt-3">
                    <span>TOTAL:</span>
                    <span class="text-green-600">Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="border-t border-gray-200 pt-4 mb-6">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Metode Bayar:</span>
                    <span class="font-semibold">{{ $penjualan->metodeBayar->metode_pembayaran ?? 'Tunai' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 font-semibold">LUNAS</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center border-t border-gray-200 pt-4">
                <p class="text-sm text-gray-600 mb-2">Terima kasih telah berbelanja di ApotekSehat</p>
                <p class="text-xs text-gray-500">Barang yang sudah dibeli tidak dapat dikembalikan</p>
                <p class="text-xs text-gray-500 mt-4">Struk ini sah sebagai bukti pembayaran</p>
                <div class="mt-6 text-xs text-gray-400">
                    <p>Generated on {{ now()->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex justify-center space-x-4 no-print">
            <button onclick="window.print()"
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 text-white rounded-lg hover:from-blue-700 hover:to-cyan-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Struk
            </button>
            <a href="{{ route('kasir.pos.index') }}"
               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Transaksi Baru
            </a>
        </div>
    </div>

    <script>
        // Auto print on load
        window.onload = function() {
            // Optional: auto print after 1 second
            setTimeout(() => {
                window.print();
            }, 1000);
        };
    </script>
</body>
</html>
