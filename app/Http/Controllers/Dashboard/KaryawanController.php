<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Pengiriman;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:karyawan');
    // }

    public function index()
    {
        // Statistik untuk karyawan (umum/support)
        $stats = [
            'pengiriman_hari_ini' => Pengiriman::whereDate('tgl_kirim', today())
                ->count(),
            'pengiriman_sedang_dikirim' => Pengiriman::where('status_kirim', 'Sedang dikirim')
                ->whereDate('tgl_kirim', today())
                ->count(),
            'pengiriman_selesai' => Pengiriman::where('status_kirim', 'Tiba di Tujuan')
                ->whereDate('tgl_kirim', today())
                ->count(),
            'total_pelanggan' => Pelanggan::count(),
        ];

        // Data untuk karyawan
        $todayDeliveries = $this->getTodayDeliveries();
        $deliveryStatus = $this->getDeliveryStatus();
        $recentCustomers = $this->getRecentCustomers();

        return view('dashboard.karyawan.index', compact(
            'stats',
            'todayDeliveries',
            'deliveryStatus',
            'recentCustomers'
        ));
    }

    private function getTodayDeliveries()
    {
        return Pengiriman::with(['penjualan.pelanggan', 'penjualan.jenisPengiriman'])
            ->whereDate('tgl_kirim', today())
            ->orderBy('tgl_kirim', 'asc')
            ->limit(10)
            ->get();
    }

    private function getDeliveryStatus()
    {
        return DB::table('pengiriman')
            ->select(
                'status_kirim',
                DB::raw('COUNT(*) as total')
            )
            ->whereDate('tgl_kirim', today())
            ->groupBy('status_kirim')
            ->get();
    }

    private function getRecentCustomers()
    {
        return Pelanggan::withCount('penjualan')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }
}