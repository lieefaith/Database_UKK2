<?php

namespace App\Http\Controllers\Dashboard\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'metodeBayar', 'jenisPengiriman'])
            ->whereNotNull('id_jenis_kiriman') // Filter only online orders
            ->whereHas('jenisPengiriman', function($q) {
                $q->where('nama_ekspedisi', '!=', 'Ambil di Toko');
            })
            ->whereHas('pelanggan', function($q) {
                $q->where('email', '!=', 'pelanggan@apotek.com');
            })
            ->orderBy('tgl_penjualan', 'desc');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status_order', $request->status);
        }

        $transaksi = $query->paginate(25);

        return view('dashboard.karyawan.transaksi.index', compact('transaksi'));
    }

    public function show(Penjualan $transaksi)
    {
        $transaksi->load(['pelanggan', 'metodeBayar', 'jenisPengiriman', 'detailPenjualan.obat']);

        return view('dashboard.karyawan.transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, Penjualan $transaksi)
    {
        // Check if status is final (cannot be changed)
        $finalStatuses = ['Selesai', 'Bermasalah', 'Dibatalkan Pembeli', 'Dibatalkan Penjual'];
        
        if (in_array($transaksi->status_order, $finalStatuses)) {
            return back()->with('error', 'Status transaksi sudah final dan tidak dapat diubah.');
        }

        $request->validate([
            'status_order' => 'required|in:Menunggu Konfirmasi,Diproses,Menunggu Kurir,Dibatalkan Penjual',
            'keterangan_status' => 'nullable|string',
        ]);

        $transaksi->update([
            'status_order' => $request->status_order,
            'keterangan_status' => $request->keterangan_status,
        ]);

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }
}
