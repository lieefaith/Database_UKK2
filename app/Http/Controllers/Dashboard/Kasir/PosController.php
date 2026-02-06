<?php

namespace App\Http\Controllers\Dashboard\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\MetodeBayar;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:kasir');
    // }

    public function index()
    {
        $obat = Obat::where('stok', '>', 0, 'and')
            ->orderBy('nama_obat')
            ->get();

        $metodeBayar = MetodeBayar::all();

        return view('dashboard.kasir.pos', compact('obat', 'metodeBayar'));
    }

    public function searchObat(Request $request)
    {
        $query = Obat::where('stok', '>', 0, 'and');

        if ($request->has('search')) {
            $query->where('nama_obat', 'like', '%' . $request->search . '%');
        }

        $obat = $query->limit(10)->get();

        return response()->json($obat);
    }

    public function processPayment(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:obat,id',
            'items.*.quantity' => 'required|integer|min:1',
            'id_metode_pembayaran' => 'required|exists:metode_bayar,id',
            'total' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Get walk-in customer account (for in-store purchases)
            $walkInCustomer = \App\Models\Pelanggan::where('email', '=', 'pelanggan@apotek.com', 'and')->first(['*']);
            if (!$walkInCustomer) {
                throw new \Exception('Walk-in customer account not found. Please contact administrator.');
            }

            // Get default pickup/in-store shipping method (Kasir)
            // User specified: nama_ekspedisi is "Ambil di Toko"
            $defaultShipping = \App\Models\JenisPengiriman::where('nama_ekspedisi', 'Ambil di Toko')->first();
            if (!$defaultShipping) {
                // Fallback or error if 'Ambil di Toko' method doesn't exist
                 throw new \Exception("Metode pengiriman dengan nama 'Ambil di Toko' tidak ditemukan. Mohon tambahkan di database.");
            }

            // Create Penjualan
            $penjualan = Penjualan::create([
                'id_metode_pembayaran' => $request->id_metode_pembayaran,
                'id_jenis_kiriman' => $defaultShipping->id,
                'id_pelanggan' => $walkInCustomer->id,
                'tgl_penjualan' => now(),
                'total_bayar' => $request->total,
                'status_order' => 'Selesai',
                'ongkos_kirim' => 0,
                'biaya_app' => 0,
            ]);

            $updatedStocks = [];
            // Create Detail Penjualan and update stock
            foreach ($request->items as $item) {
                $obat = Obat::find($item['id'], ['*']);

                // Check stock
                if ($obat->stok < $item['quantity']) {
                    throw new \Exception("Stok {$obat->nama_obat} tidak mencukupi");
                }

                // Create detail
                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id,
                    'id_obat' => $item['id'],
                    'jumlah_beli' => $item['quantity'],
                    'harga_beli' => $obat->harga_jual,
                    'subtotal' => $obat->harga_jual * $item['quantity'],
                ]);

                // Update stock
                $obat->decrement('stok', $item['quantity']);
                $updatedStocks[$item['id']] = $obat->stok - $item['quantity']; // Calculate new stock
            }

            // Create Pengiriman Record (Completed)
            \App\Models\Pengiriman::create([
                'id_penjualan' => $penjualan->id,
                'no_invoice' => 'INV-' . str_pad($penjualan->id, 6, '0', STR_PAD_LEFT),
                'tgl_kirim' => now(),
                'tgl_terima' => now(),
                'status_kirim' => 'Tiba di Tujuan',
                'nama_kurir' => 'Diambil Langsung',
                'telpon_kurir' => '-',
                'keterangan' => 'Transaksi Langsung di Kasir (POS)',
            ]);

            DB::commit();

            $receiptHtml = view('dashboard.kasir.receipt', compact('penjualan'))->render();

            return response()->json([
                'success' => true,
                'invoice_no' => 'INV-' . str_pad($penjualan->id, 6, '0', STR_PAD_LEFT),
                'total' => $penjualan->total_bayar,
                'transaction_time' => $penjualan->created_at->translatedFormat('d F Y H:i:s'), // Format as needed
                'updated_stocks' => $updatedStocks,
                'receipt_html' => $receiptHtml,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Illuminate\Support\Facades\Log::error('POS transaction error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500); // 500 Internal Server Error
        }
    }

    public function printReceipt($id)
    {
        $penjualan = Penjualan::with(['detailPenjualan.obat', 'metodeBayar'])
            ->findOrFail($id);

        return view('dashboard.kasir.receipt', compact('penjualan'));
    }
}