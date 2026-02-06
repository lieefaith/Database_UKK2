<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlamatController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        return view('pelanggan.alamat.index', compact('pelanggan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'slot' => 'required|in:1,2,3',
            'alamat' => 'required|string|max:500',
            'kota' => 'nullable|string|max:100',
            'propinsi' => 'nullable|string|max:100',
            'kodepos' => 'nullable|string|max:20',
        ]);

        $pelanggan = Auth::guard('pelanggan')->user();
        $slot = $request->slot;

        $pelanggan->update([
            "alamat{$slot}" => $request->alamat,
            "kota{$slot}" => $request->kota,
            "propinsi{$slot}" => $request->propinsi,
            "kodepos{$slot}" => $request->kodepos,
        ]);

        return back()->with('success', "Alamat {$slot} berhasil diperbarui.");
    }
}
