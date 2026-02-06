<?php

namespace App\Http\Controllers\Dashboard\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\JenisPengiriman;
use Illuminate\Http\Request;

class JenisPengirimanController extends Controller
{
    public function index()
    {
        $jenisPengiriman = JenisPengiriman::latest('created_at')->paginate(25);
        return view('dashboard.pemilik.jenis-pengiriman.index', compact('jenisPengiriman'));
    }

    public function create()
    {
        return view('dashboard.pemilik.jenis-pengiriman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:ekonomi,kargo,regular,sameday,standar',
            'nama_ekspedisi' => 'required|string|max:255',
            'logo_ekspedisi' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle logo upload (now required)
        $file = $request->file('logo_ekspedisi');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('logos/ekspedisi'), $filename);
        $validated['logo_ekspedisi'] = 'logos/ekspedisi/' . $filename;

        JenisPengiriman::create($validated);

        return redirect()->route('pemilik.jenis-pengiriman.index')
            ->with('success', 'Jenis pengiriman berhasil ditambahkan.');
    }

    public function edit(JenisPengiriman $jenisPengiriman)
    {
        return view('dashboard.pemilik.jenis-pengiriman.edit', compact('jenisPengiriman'));
    }

    public function update(Request $request, JenisPengiriman $jenisPengiriman)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:ekonomi,kargo,regular,sameday,standar',
            'nama_ekspedisi' => 'required|string|max:255',
            'logo_ekspedisi' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo_ekspedisi')) {
            // Delete old logo if exists
            if ($jenisPengiriman->logo_ekspedisi && file_exists(public_path($jenisPengiriman->logo_ekspedisi))) {
                unlink(public_path($jenisPengiriman->logo_ekspedisi));
            }
            
            $file = $request->file('logo_ekspedisi');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('logos/ekspedisi'), $filename);
            $validated['logo_ekspedisi'] = 'logos/ekspedisi/' . $filename;
        }

        $jenisPengiriman->update($validated);

        return redirect()->route('pemilik.jenis-pengiriman.index')
            ->with('success', 'Jenis pengiriman berhasil diperbarui.');
    }

    public function destroy(JenisPengiriman $jenisPengiriman)
    {
        // Delete logo if exists
        if ($jenisPengiriman->logo_ekspedisi && file_exists(public_path($jenisPengiriman->logo_ekspedisi))) {
            unlink(public_path($jenisPengiriman->logo_ekspedisi));
        }
        
        JenisPengiriman::destroy($jenisPengiriman->id);
        return back()->with('success', 'Jenis pengiriman berhasil dihapus.');
    }
}
