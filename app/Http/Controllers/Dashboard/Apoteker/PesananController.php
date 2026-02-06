<?php

namespace App\Http\Controllers\Dashboard\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Penjualan::with(['pelanggan', 'detail.obat'])
            ->orderBy('created_at', 'desc')
            ->paginate(25);
            
        return view('dashboard.apoteker.pesanan.index', compact('pesanan'));
    }

    public function show(Penjualan $pesanan)
    {
        $pesanan->load(['pelanggan', 'detail.obat', 'metodePembayaran', 'jenisPengiriman']);
        return view('dashboard.apoteker.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Penjualan $pesanan)
    {
        $request->validate([
            'status_order' => 'required|in:Diproses,Dikirim,Selesai,Dibatalkan Penjual,Menunggu Kurir'
        ]);

        $pesanan->update([
            'status_order' => $request->status_order
        ]);

        // If cancelled by seller, maybe restore stock? 
        // Logic for restoring stock should be here if needed.
        if ($request->status_order == 'Dibatalkan Penjual') {
             foreach ($pesanan->detail as $detail) {
                 $detail->obat->increment('stok', $detail->jumlah_beli);
             }
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
