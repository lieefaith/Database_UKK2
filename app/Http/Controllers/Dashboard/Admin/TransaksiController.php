<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'metodeBayar', 'jenisPengiriman'])
            ->orderBy('tgl_penjualan', 'desc');

        // Search functionality (case-insensitive)
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(id) like ?', ["%{$search}%"])
                  ->orWhereHas('pelanggan', function($q) use ($search) {
                      $q->whereRaw('LOWER(nama_pelanggan) like ?', ["%{$search}%"]);
                  });
            });
        }

        // Filter by date
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tgl_penjualan', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status_order', $request->status);
        }

        $transaksi = $query->paginate(25);

        // Stats
        $stats = [
            'total_transaksi' => Penjualan::count(),
            'penjualan_hari_ini' => Penjualan::whereDate('tgl_penjualan', today())->count(),
            'menunggu_diproses' => Penjualan::where('status_order', 'Menunggu Konfirmasi')->count(),
            'total_pendapatan' => Penjualan::sum('total_bayar'),
        ];

        return view('dashboard.admin.transaksi.index', compact('transaksi', 'stats'));
    }

    public function show(Penjualan $transaksi)
    {
        $transaksi->load(['pelanggan', 'metodeBayar', 'jenisPengiriman', 'detailPenjualan.obat']);

        return view('dashboard.admin.transaksi.show', compact('transaksi'));
    }

    public function print(Penjualan $transaksi)
    {
        $transaksi->load(['pelanggan', 'metodeBayar', 'jenisPengiriman', 'detailPenjualan.obat']);

        return view('dashboard.admin.transaksi.print', compact('transaksi'));
    }

    public function updateStatus(Request $request, Penjualan $transaksi)
    {
        $request->validate([
            'status_order' => 'required|in:Menunggu Konfirmasi,Diproses,Dikirim,Selesai,Dibatalkan',
            'keterangan_status' => 'nullable|string',
        ]);

        $transaksi->update([
            'status_order' => $request->status_order,
            'keterangan_status' => $request->keterangan_status,
        ]);

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }
}