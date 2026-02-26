<?php

namespace App\Http\Controllers\Dashboard\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index()
    {
        // Ambil semua resep untuk statistik
        $totalResep = Penjualan::whereNotNull('url_resep')->count();
        $menungguResep = Penjualan::whereNotNull('url_resep')
            ->where('status_order', 'Menunggu Konfirmasi')
            ->count();
        $diterimaResep = Penjualan::whereNotNull('url_resep')
            ->where('status_order', 'Diproses')
            ->count();
        $ditolakResep = Penjualan::whereNotNull('url_resep')
            ->where('status_order', 'Dibatalkan Penjual')
            ->count();

        // Ambil resep yang menunggu untuk ditampilkan di tabel
        $resep = Penjualan::whereNotNull('url_resep')
            ->where('status_order', 'Menunggu Konfirmasi')
            ->with('pelanggan')
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        return view('dashboard.apoteker.resep.index', compact(
            'resep',
            'totalResep',
            'menungguResep',
            'diterimaResep',
            'ditolakResep'
        ));
    }

    public function show(Penjualan $resep)
    {
        $resep->load(['pelanggan', 'detailPenjualan.obat']);
        return view('dashboard.apoteker.resep.show', compact('resep'));
    }

    public function verify(Request $request, Penjualan $resep)
    {
        $request->validate([
            'status' => 'required|in:diterima,ditolak',
            'catatan' => 'nullable|required_if:status,ditolak|string',
        ]);

        if ($request->status === 'ditolak') {
            $resep->update([
                'status_order' => 'Dibatalkan Penjual',
                'keterangan_status' => $request->catatan,
            ]);

            // Restore Stock
            foreach ($resep->detailPenjualan as $detail) {
                $detail->obat->increment('stok', $detail->jumlah_beli);
            }
            
            return redirect()->route('apoteker.resep.index')
                ->with('success', 'Resep ditolak dan stok dikembalikan.');
        } else {
            // Accepted
            $resep->update([
                'status_order' => 'Diproses',
                'keterangan_status' => null,
            ]);

            return redirect()->route('apoteker.resep.index')
                ->with('success', 'Resep diterima dan pesanan sedang diproses.');
        }
    }
}