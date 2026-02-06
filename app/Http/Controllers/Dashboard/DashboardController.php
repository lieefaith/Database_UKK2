<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Redirect berdasarkan role
        switch ($user->jabatan) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'pemilik':
                return redirect()->route('pemilik.dashboard');
            case 'apoteker':
                return redirect()->route('apoteker.dashboard');
            case 'kasir':
                return redirect()->route('kasir.dashboard');
            case 'karyawan':
                return redirect()->route('karyawan.dashboard');
            default:
                abort(403, 'Role tidak dikenali.');
        }
    }
}
