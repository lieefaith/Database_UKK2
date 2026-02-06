<?php

namespace App\Http\Controllers\Dashboard\Admin;

use Carbon\Carbon;
use App\Models\Pembelian;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Default to current month
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Total Penjualan
        $totalPenjualan = Penjualan::whereBetween('tgl_penjualan', [$startDate, $endDate])
            ->sum('total_bayar');

        // Total Pembelian
        $totalPembelian = Pembelian::whereBetween('tgl_pembelian', [$startDate, $endDate])
            ->sum('total_bayar');

        // Total Laba
        $laba = $totalPenjualan - $totalPembelian;

        // Jumlah Transaksi
        $jumlahTransaksi = Penjualan::whereBetween('tgl_penjualan', [$startDate, $endDate])
            ->count();

        // Produk Terlaris
        $produkTerlaris = DB::table('detail_penjualan')
            ->join('obat', 'detail_penjualan.id_obat', '=', 'obat.id')
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id')
            ->whereBetween('penjualan.tgl_penjualan', [$startDate, $endDate])
            ->select('obat.nama_obat', DB::raw('SUM(detail_penjualan.jumlah_beli) as total_terjual'))
            ->groupBy('obat.id', 'obat.nama_obat')
            ->orderBy('total_terjual', 'desc')
            ->limit(10)
            ->get();

        // Chart Data - Penjualan Harian
        $penjualanHarian = Penjualan::whereBetween('tgl_penjualan', [$startDate, $endDate])
            ->select(
                DB::raw('DATE(tgl_penjualan) as date'),
                DB::raw('SUM(total_bayar) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('dashboard.admin.laporan.index', compact(
            'totalPenjualan',
            'totalPembelian',
            'laba',
            'jumlahTransaksi',
            'produkTerlaris',
            'penjualanHarian',
            'startDate',
            'endDate'
        ));
    }
}
