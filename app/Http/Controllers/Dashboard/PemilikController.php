<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PemilikController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:pemilik');
    // }

    public function index()
    {
        // Statistik khusus pemilik
        $totalPendapatanTahunIni = DB::table('penjualan')
            ->whereYear('tgl_penjualan', now()->year)
            ->sum('total_bayar');

        $totalPengeluaran = DB::table('pembelian')
            ->whereYear('tgl_pembelian', now()->year)
            ->sum('total_bayar');

        $labaBersih = $totalPendapatanTahunIni - $totalPengeluaran;

        // Chart Data: Monthly Income & Expense
        $chartData = [
            'income' => [],
            'expense' => []
        ];

        for ($i = 1; $i <= 12; $i++) {
            $monthIncome = DB::table('penjualan')
                ->whereYear('tgl_penjualan', now()->year)
                ->whereMonth('tgl_penjualan', $i)
                ->sum('total_bayar');
            
            $monthExpense = DB::table('pembelian')
                ->whereYear('tgl_pembelian', now()->year)
                ->whereMonth('tgl_pembelian', $i)
                ->sum('total_bayar');

            $chartData['income'][] = $monthIncome;
            $chartData['expense'][] = $monthExpense;
        }

        return view('dashboard.pemilik.index', compact(
            'totalPendapatanTahunIni',
            'totalPengeluaran',
            'labaBersih',
            'chartData'
        ));
    }

    public function laporanKeuangan(Request $request)
    {
        // Default to current month if not specified
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        // Totals
        $totalPendapatan = DB::table('penjualan')
            ->whereBetween('tgl_penjualan', [$startDate, $endDate])
            ->sum('total_bayar');

        $totalPengeluaran = DB::table('pembelian')
            ->whereBetween('tgl_pembelian', [$startDate, $endDate])
            ->sum('total_bayar');

        $labaBersih = $totalPendapatan - $totalPengeluaran;
        $totalTransaksi = DB::table('penjualan')
            ->whereBetween('tgl_penjualan', [$startDate, $endDate])
            ->count();

        // Chart Data (Daily for selected period)
        $chartLabels = [];
        $incomeData = [];
        $expenseData = [];
        
        $period = new \DatePeriod(
            new \DateTime($startDate),
            new \DateInterval('P1D'),
            (new \DateTime($endDate))->modify('+1 day')
        );

        foreach ($period as $date) {
            $d = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d M');
            
            $incomeData[] = DB::table('penjualan')
                ->whereDate('tgl_penjualan', $d)
                ->sum('total_bayar');
                
            $expenseData[] = DB::table('pembelian')
                ->whereDate('tgl_pembelian', $d)
                ->sum('total_bayar');
        }

        // Transactions History (Combine Penjualan and Pembelian)
        $penjualan = DB::table('penjualan')
            ->select('id', 'tgl_penjualan as tanggal', 'total_bayar as nominal', DB::raw("'Masuk' as type"), DB::raw("'Penjualan' as keterangan"))
            ->whereBetween('tgl_penjualan', [$startDate, $endDate]);

        $transactions = DB::table('pembelian')
            ->select('id', 'tgl_pembelian as tanggal', 'total_bayar as nominal', DB::raw("'Keluar' as type"), DB::raw("'Pembelian' as keterangan"))
            ->whereBetween('tgl_pembelian', [$startDate, $endDate])
            ->union($penjualan)
            ->orderBy('tanggal', 'desc')
            ->limit(100) // Limit for performance
            ->get();

        // 1. Top 5 Obat Terlaris (by Quantity)
        $topObat = DB::table('detail_penjualan')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id')
            ->join('obat', 'detail_penjualan.id_obat', '=', 'obat.id')
            ->whereBetween('penjualan.tgl_penjualan', [$startDate, $endDate])
            ->select('obat.nama_obat', DB::raw('SUM(detail_penjualan.jumlah_beli) as total_qty'))
            ->groupBy('obat.id', 'obat.nama_obat')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // 2. Pengeluaran per Distributor (Top 5)
        $topDistributor = DB::table('pembelian')
            ->join('distributor', 'pembelian.id_distributor', '=', 'distributor.id')
            ->whereBetween('pembelian.tgl_pembelian', [$startDate, $endDate])
            ->select('distributor.nama_distributor', DB::raw('SUM(pembelian.total_bayar) as total_bayar'))
            ->groupBy('distributor.id', 'distributor.nama_distributor')
            ->orderByDesc('total_bayar')
            ->limit(5)
            ->get();

        // 3. Metode Pembayaran
        $metodePembayaran = DB::table('penjualan')
            ->join('metode_bayar', 'penjualan.id_metode_pembayaran', '=', 'metode_bayar.id')
            ->whereBetween('penjualan.tgl_penjualan', [$startDate, $endDate])
            ->select('metode_bayar.metode_pembayaran', DB::raw('COUNT(penjualan.id) as total_trx'))
            ->groupBy('metode_bayar.id', 'metode_bayar.metode_pembayaran')
            ->orderByDesc('total_trx')
            ->get();
        
        // Calculate Total Trx for percentages
        $totalTrxCount = $metodePembayaran->sum('total_trx');
        $totalPembelianCount = $topDistributor->sum('total_bayar'); // This is actually sum of money, not count, for distribution chart logic if needed, but here simple list

        return view('dashboard.pemilik.laporan-keuangan', compact(
            'startDate', 'endDate',
            'totalPendapatan', 'totalPengeluaran', 'labaBersih', 'totalTransaksi',
            'chartLabels', 'incomeData', 'expenseData',
            'transactions',
            'topObat', 'topDistributor', 'metodePembayaran', 'totalTrxCount', 'totalPembelianCount'
        ));
    }
}