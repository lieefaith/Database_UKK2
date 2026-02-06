<?php

namespace App\Http\Controllers\Dashboard\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:kasir');
    // }

    public function index(Request $request)
    {
        $query = Penjualan::with(['metodeBayar', 'pelanggan', 'jenisPengiriman'])
            ->whereDate('tgl_penjualan', today())
            ->orderBy('created_at', 'desc');

        // Search by invoice number or customer name
        if ($request->filled('search')) {
            $search = $request->search;
            
            // Remove 'INV-' prefix if user typed it
            $searchId = str_replace(['INV-', 'inv-'], '', $search);
            
            $query->where(function($q) use ($search, $searchId) {
                // Search by ID (invoice number)
                if (is_numeric($searchId)) {
                    $q->where('id', $searchId);
                }
                // Search by customer name
                $q->orWhereHas('pelanggan', function($q) use ($search) {
                    $q->where('nama_pelanggan', 'like', '%' . $search . '%');
                });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status_order', $request->status);
        }

        $transaksi = $query->paginate(25);

        $totalHarian = Penjualan::whereDate('tgl_penjualan', today())
            ->sum('total_bayar');

        $jumlahTransaksi = Penjualan::whereDate('tgl_penjualan', today())
            ->count();

        return view('dashboard.kasir.transaksi.index', compact('transaksi', 'totalHarian', 'jumlahTransaksi'));
    }

    public function show(Penjualan $transaksi)
    {
        $transaksi->load(['metodeBayar', 'detailPenjualan.obat']);

        return view('dashboard.kasir.transaksi.show', compact('transaksi'));
    }

    public function complete(Penjualan $transaksi)
    {
        // Validasi status awal harus 'Menunggu Konfirmasi'
        if ($transaksi->status_order !== 'Menunggu Konfirmasi') {
            return back()->with('error', 'Pesanan tidak dalam status Menunggu Konfirmasi.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($transaksi) {
            // Update status penjualan
            $transaksi->update([
                'status_order' => 'Selesai',
                // Opsional: jika ingin mencatat waktu selesai di field lain, tambahkan di sini
                // 'updated_at' otomatis terupdate
            ]);

            // Cek jika ada pengiriman (misal Ambil di Toko)
            if ($transaksi->pengiriman) {
                $transaksi->pengiriman->update([
                    'status_kirim' => 'Tiba di Tujuan',
                    'tgl_terima' => now(),
                    'keterangan' => 'Pesanan diambil di toko (Selesai)',
                ]);
            } else {
                // Jika data pengiriman belum ada (kasus lama), buat baru untuk konsistensi
                \App\Models\Pengiriman::create([
                    'id_penjualan' => $transaksi->id,
                    'no_invoice' => 'INV-' . str_pad($transaksi->id, 6, '0', STR_PAD_LEFT),
                    'tgl_kirim' => now(),
                    'tgl_terima' => now(),
                    'status_kirim' => 'Tiba di Tujuan',
                    'nama_kurir' => 'Diambil Sendiri',
                    'telpon_kurir' => '-',
                    'keterangan' => 'Pesanan diambil di toko (Selesai)',
                ]);
            }
        });

        return back()->with('success', 'Pesanan berhasil diselesaikan.');
    }

    public function destroy(Penjualan $transaksi)
    {
        // Only allow cancellation if transaction is recent
        if ($transaksi->created_at->diffInHours(now()) > 24) {
            return back()->with('error', 'Transaksi hanya dapat dibatalkan dalam 24 jam.');
        }

        // Restore stock
        foreach ($transaksi->detailPenjualan as $detail) {
            $detail->obat->increment('stok', $detail->jumlah_beli);
        }

        $transaksi->update(['status_order' => 'Dibatalkan Pembeli']);

        return back()->with('success', 'Transaksi berhasil dibatalkan dan stok dikembalikan.');
    }
}