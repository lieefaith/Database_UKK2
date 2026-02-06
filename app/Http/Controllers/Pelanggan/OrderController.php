<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        
        // Exclude walk-in transactions from customer's order history
        $orders = Penjualan::with(['metodeBayar', 'jenisPengiriman'])
            ->where('id_pelanggan', '=', $pelanggan->id, 'and')
            ->whereHas('pelanggan', function($query) {
                $query->where('email', '!=', 'pelanggan@apotek.com');
            })
            ->orderBy('tgl_penjualan', 'desc')
            ->paginate(10);

        return view('pelanggan.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        
        $order = Penjualan::with(['detailPenjualan.obat', 'metodeBayar', 'jenisPengiriman', 'pengiriman'])
            ->where('id', '=', $id, 'and')
            ->where('id_pelanggan', '=', $pelanggan->id, 'and')
            ->firstOrFail();

        return view('pelanggan.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        
        $order = Penjualan::where('id', '=', $id, 'and')
            ->where('id_pelanggan', '=', $pelanggan->id, 'and')
            ->firstOrFail();

        $request->validate([
            'status_order' => 'required|in:Dibatalkan Pembeli,Selesai,Bermasalah',
        ]);

        // Logic validation
        if ($request->status_order == 'Dibatalkan Pembeli' && $order->status_order != 'Menunggu Konfirmasi') {
            return back()->with('error', 'Pesanan hanya bisa dibatalkan jika status masih Menunggu Konfirmasi.');
        }

        $order->update([
            'status_order' => $request->status_order
        ]);

        if ($request->status_order == 'Dibatalkan Pembeli') {
            // Restore Stock
            foreach ($order->detailPenjualan as $detail) {
                $detail->obat->increment('stok', $detail->jumlah_beli);
            }
            $msg = 'Pesanan berhasil dibatalkan.';
        } elseif (in_array($request->status_order, ['Selesai', 'Bermasalah'])) {
             // Auto update status kirim if order is selesai or bermasalah (assumed arrived)
            if ($order->pengiriman) {
                $order->pengiriman()->update([
                    'status_kirim' => 'Tiba di Tujuan',
                    'tgl_tiba' => now()
                ]);
            }
            $msg = $request->status_order == 'Selesai' 
                ? 'Pesanan selesai. Terima kasih telah berbelanja.' 
                : 'Laporan masalah berhasil dikirim.';
        } else {
            $msg = 'Status pesanan berhasil diperbarui.';
        }

        return back()->with('success', $msg);
    }
}
