<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Obat;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Pembelian;
use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:admin');
    // }

    public function index()
    {
        // $user = Auth::user();
        // dd($user->jabatan);

        // Statistik untuk admin
        // Statistik untuk admin
        $stats = [
            'total_penjualan' => Penjualan::count(),
            'total_pendapatan' => Penjualan::sum('total_bayar'),
            'obat_stok_rendah' => Obat::where('stok', '<', 10)->count(),
            'total_pelanggan' => Pelanggan::count(),
            'total_transaksi_bulan_ini' => Penjualan::whereMonth('tgl_penjualan', now()->month)
                ->count(),
            'pembelian_bulan_ini' => Pembelian::whereMonth('tgl_pembelian', now()->month)
                ->count(),
        ];

        // Data untuk admin
        $recentSales = $this->getRecentSales();
        $lowStockProducts = $this->getLowStockProducts();
        $pendingOrders = $this->getPendingOrders();

        return view('dashboard.admin.index', compact(
            'stats',
            'recentSales',
            'lowStockProducts',
            'pendingOrders'
        ));
    }

    private function getRecentSales()
    {
        return Penjualan::with('pelanggan')
            ->orderBy('tgl_penjualan', 'desc')
            ->limit(10)
            ->get();
    }

    private function getLowStockProducts()
    {
        return Obat::where('stok', '<', 10)
            ->orderBy('stok', 'asc')
            ->limit(10)
            ->get();
    }

    private function getPendingOrders()
    {
        return Penjualan::where('status_order', 'pending')
            ->with('pelanggan')
            ->orderBy('tgl_penjualan', 'desc')
            ->limit(10)
            ->get();
    }
}
