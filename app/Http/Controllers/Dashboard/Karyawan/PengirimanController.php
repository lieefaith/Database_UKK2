<?php

namespace App\Http\Controllers\Dashboard\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Pengiriman;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function index()
    {
        $pengiriman = Pengiriman::with('penjualan.pelanggan')
            ->whereHas('penjualan.jenisPengiriman', function($q) {
                $q->where('nama_ekspedisi', '!=', 'Ambil di Toko');
            })
            ->whereHas('penjualan.pelanggan', function($q) {
                $q->where('email', '!=', 'pelanggan@apotek.com');
            })
            ->latest()
            ->paginate(25);
        return view('dashboard.karyawan.pengiriman.index', compact('pengiriman'));
    }

    public function edit(Pengiriman $pengiriman)
    {
        return view('dashboard.karyawan.pengiriman.edit', compact('pengiriman'));
    }

    public function update(Request $request, Pengiriman $pengiriman)
    {
        $validated = $request->validate([
            'status_kirim' => 'required|in:Sedang dikirim,Tiba di Tujuan',
            'nama_kurir' => 'required|string|max:255',
            'telpon_kurir' => 'required|string|max:20',
            'keterangan' => 'nullable|string',
            'tgl_tiba' => 'nullable|date',
            // 'bukti_foto' => 'nullable|image', // To be implemented if file upload is needed
        ]);

        if ($request->status_kirim == 'Tiba di Tujuan' && !$request->tgl_tiba) {
            $validated['tgl_tiba'] = now();
        }

        $pengiriman->update($validated);

        return redirect()->route('karyawan.pengiriman.index')
            ->with('success', 'Status pengiriman berhasil diperbarui.');
    }
}
