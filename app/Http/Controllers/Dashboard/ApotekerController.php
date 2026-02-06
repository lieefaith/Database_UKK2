<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\JenisObat;
use Illuminate\Support\Facades\DB;

class ApotekerController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:apoteker');
    // }

    public function index()
    {
        // Statistik untuk apoteker
        $stats = [
            'total_obat' => Obat::count('*'),
            'obat_habis' => Obat::where('stok', '=', 0)->count('*'),
            'obat_stok_rendah' => Obat::where('stok', '<', 10, 'and')->where('stok', '>', 0, 'and')->count('*'),
            'obat_stok_aman' => Obat::where('stok', '>=', 10, 'and')->count('*'),
            'jenis_obat' => JenisObat::count('*'),
            'pembelian_bulan_ini' => Pembelian::whereMonth('tgl_pembelian', '=', now()->month, 'and')
                ->count('*'),
        ];

        // Data untuk apoteker
        $expiringSoon = $this->getExpiringSoon();
        $stockMovement = $this->getStockMovement();


        return view('dashboard.apoteker.index', compact(
            'stats',
            'expiringSoon',
            'stockMovement',

        ));
    }

    private function getExpiringSoon()
    {
        return Obat::where('stok', '<', 10, 'and')
            ->orderBy('stok', 'asc')
            ->limit(10)
            ->get();
    }

    private function getStockMovement()
    {
        $currentMonth = now()->month;
        $lastMonth = now()->subMonth()->month;
        $currentYear = now()->year;
        $lastMonthYear = now()->subMonth()->year;

        $movements = DB::table('detail_penjualan')
            ->join('obat', 'detail_penjualan.id_obat', '=', 'obat.id')
            ->select(
                'obat.id',
                'obat.nama_obat',
                DB::raw('SUM(detail_penjualan.jumlah_beli) as terjual_bulan_ini')
            )
            ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id')
            ->whereMonth('penjualan.tgl_penjualan', $currentMonth)
            ->whereYear('penjualan.tgl_penjualan', $currentYear)
            ->groupBy('obat.id', 'obat.nama_obat')
            ->orderBy('terjual_bulan_ini', 'desc')
            ->limit(10)
            ->get();

        // Calculate trends
        foreach ($movements as $item) {
            $lastMonthSales = DB::table('detail_penjualan')
                ->join('penjualan', 'detail_penjualan.id_penjualan', '=', 'penjualan.id')
                ->where('detail_penjualan.id_obat', $item->id)
                ->whereMonth('penjualan.tgl_penjualan', $lastMonth)
                ->whereYear('penjualan.tgl_penjualan', $lastMonthYear)
                ->sum('detail_penjualan.jumlah_beli');
            
            $item->terjual_bulan_lalu = $lastMonthSales;

            if ($lastMonthSales > 0) {
                $change = $item->terjual_bulan_ini - $lastMonthSales;
                $item->trend_percentage = round(($change / $lastMonthSales) * 100);
            } else {
                $item->trend_percentage = $item->terjual_bulan_ini > 0 ? 100 : 0;
            }
        }

        return $movements;
    }


}