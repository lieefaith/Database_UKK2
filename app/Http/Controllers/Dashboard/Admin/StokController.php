<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index()
    {
        $obat = Obat::with(['jenis'])->latest()->paginate(25);
        return view('dashboard.admin.stok.index', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        return view('dashboard.admin.stok.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'stok' => 'required|integer|min:0',
        ]);

        $obat->update([
            'stok' => $request->stok
        ]);

        return redirect()->route('admin.stok.index')->with('success', 'Stok obat berhasil diperbarui.');
    }
}
