<?php

namespace App\Http\Controllers\Dashboard\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        $distributor = Distributor::orderBy('nama_distributor', 'asc')
            ->paginate(25);

        return view('dashboard.pemilik.distributor.index', compact('distributor'));
    }

    public function create()
    {
        return view('dashboard.pemilik.distributor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_distributor' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        Distributor::create($validated);

        return redirect()->route('pemilik.distributor.index')
            ->with('success', 'Distributor berhasil ditambahkan.');
    }

    public function edit(Distributor $distributor)
    {
        return view('dashboard.pemilik.distributor.edit', compact('distributor'));
    }

    public function update(Request $request, Distributor $distributor)
    {
        $validated = $request->validate([
            'nama_distributor' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $distributor->update($validated);

        return redirect()->route('pemilik.distributor.index')
            ->with('success', 'Distributor berhasil diperbarui.');
    }

    public function destroy(Distributor $distributor)
    {
        Distributor::destroy($distributor->id);

        return back()->with('success', 'Distributor berhasil dihapus.');
    }
}
