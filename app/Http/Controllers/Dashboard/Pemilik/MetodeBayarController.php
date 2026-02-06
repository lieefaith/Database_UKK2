<?php

namespace App\Http\Controllers\Dashboard\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\MetodeBayar;
use Illuminate\Http\Request;

class MetodeBayarController extends Controller
{
    public function index()
    {
        $metodeBayar = MetodeBayar::latest('created_at')->paginate(25);
        return view('dashboard.pemilik.metode-bayar.index', compact('metodeBayar'));
    }

    public function create()
    {
        return view('dashboard.pemilik.metode-bayar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'metode_pembayaran' => 'required|string|max:255',
            'tempat_bayar' => 'required|string|max:255',
            'no_rekening' => 'nullable|string|max:255',
            'url_logo' => 'required|image|max:2048',
        ]);

        // Handle logo upload (now required)
        $validated['url_logo'] = $request->file('url_logo')->store('metode_bayar', 'public');

        MetodeBayar::create($validated);

        return redirect()->route('pemilik.metode-bayar.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit(MetodeBayar $metodeBayar)
    {
        return view('dashboard.pemilik.metode-bayar.edit', compact('metodeBayar'));
    }

    public function update(Request $request, MetodeBayar $metodeBayar)
    {
        $validated = $request->validate([
            'metode_pembayaran' => 'required|string|max:255',
            'tempat_bayar' => 'required|string|max:255',
            'no_rekening' => 'nullable|string|max:255',
            'url_logo' => 'nullable|image|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('url_logo')) {
            // Delete old logo if exists
            if ($metodeBayar->url_logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($metodeBayar->url_logo);
            }
            $validated['url_logo'] = $request->file('url_logo')->store('metode_bayar', 'public');
        }

        $metodeBayar->update($validated);

        return redirect()->route('pemilik.metode-bayar.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(MetodeBayar $metodeBayar)
    {
        MetodeBayar::destroy($metodeBayar->id);
        return back()->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
