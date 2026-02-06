<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:kasir');
    // }

    public function index()
    {
        // Statistik untuk kasir
        $stats = [
            'transaksi_hari_ini' => Penjualan::whereDate('tgl_penjualan', '=', today(), 'and')
                ->count(),
            'pendapatan_hari_ini' => Penjualan::whereDate('tgl_penjualan', '=', today(), 'and')
                ->sum('total_bayar'),
            'transaksi_bulan_ini' => Penjualan::whereMonth('tgl_penjualan', '=', now()->month, 'and')
                ->count(),
            'pendapatan_bulan_ini' => Penjualan::whereMonth('tgl_penjualan', '=', now()->month, 'and')
                ->sum('total_bayar'),
            'transaksi_pending' => Penjualan::where('status_order', '=', 'Menunggu Konfirmasi', 'and')
                ->whereDate('tgl_penjualan', '=', today(), 'and')
                ->count(),
            'transaksi_sukses' => Penjualan::where('status_order', '=', 'Selesai', 'and')
                ->whereDate('tgl_penjualan', '=', today(), 'and')
                ->count(),
        ];

        // Data untuk kasir
        $todayTransactions = $this->getTodayTransactions();
        $paymentMethods = $this->getPaymentMethods();
        $pendingPayments = $this->getPendingPayments();

        return view('dashboard.kasir.index', compact(
            'stats',
            'todayTransactions',
            'paymentMethods',
            'pendingPayments'
        ));
    }

    private function getTodayTransactions()
    {
        return Penjualan::with(['pelanggan', 'metodeBayar'])
            ->whereDate('tgl_penjualan', today())
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    private function getPaymentMethods()
    {
        return DB::table('penjualan')
            ->join('metode_bayar', 'penjualan.id_metode_pembayaran', '=', 'metode_bayar.id')
            ->select(
                'metode_bayar.metode_pembayaran',
                DB::raw('COUNT(penjualan.id) as total_transaksi'),
                DB::raw('SUM(penjualan.total_bayar) as total_pendapatan')
            )
            ->whereDate('penjualan.tgl_penjualan', today())
            ->groupBy('metode_bayar.id', 'metode_bayar.metode_pembayaran')
            ->get();
    }

    private function getPendingPayments()
    {
        return Penjualan::with('pelanggan')
            ->where('status_order', '=', 'Menunggu Konfirmasi', 'and')
            ->whereDate('tgl_penjualan', '=', today(), 'and')
            ->orderBy('tgl_penjualan', 'asc')
            ->limit(10)
            ->get();
    }
}