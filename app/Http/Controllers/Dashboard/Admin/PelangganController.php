<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Pelanggan::withCount('penjualan')
            ->withSum('penjualan', 'total_bayar');

        // Search functionality (case-insensitive)
        if ($request->has('search') && $request->search != '') {
            $query->whereRaw('LOWER(nama_pelanggan) LIKE ?', ['%' . strtolower($request->search) . '%']);
        }

        $pelanggan = $query->orderBy('created_at', 'desc')
            ->paginate(25)
            ->appends($request->query());

        // Stats
        $stats = [
            'total_pelanggan' => Pelanggan::count(),
            'aktif_bulan_ini' => Pelanggan::whereHas('penjualan', function ($q) {
                $q->whereMonth('tgl_penjualan', now()->month);
            })->count(),
            'registrasi_hari_ini' => Pelanggan::whereDate('created_at', today())->count(),
            'total_transaksi' => \App\Models\Penjualan::count(),
        ];

        return view('dashboard.admin.pelanggan.index', compact('pelanggan', 'stats'));
    }

    public function show(Pelanggan $pelanggan)
    {
        return view('dashboard.admin.pelanggan.show', compact('pelanggan'));
    }
}