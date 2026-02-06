<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil obat terlaris atau rekomendasi
        $featuredProducts = Obat::with('jenis')
            ->where('stok', '>', 0)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        return view('front.landing.index', compact('featuredProducts'));
    }
}
