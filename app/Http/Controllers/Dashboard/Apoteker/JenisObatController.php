<?php

namespace App\Http\Controllers\Dashboard\Apoteker;

use App\Http\Controllers\Controller;
use App\Models\JenisObat;
use Illuminate\Http\Request;

class JenisObatController extends Controller
{
    public function index()
    {
        $jenisObat = JenisObat::latest('created_at')->paginate(25);
        return view('dashboard.apoteker.jenis.index', compact('jenisObat'));
    }

    public function create()
    {
        return view('dashboard.apoteker.jenis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|string|max:255|unique:jenis_obat,jenis',
            'deskripsi_jenis' => 'required|string',
            'image_url' => 'nullable|image|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image_url')) {
            $validated['image_url'] = $request->file('image_url')->store('jenis_obat', 'public');
        }

        JenisObat::create($validated);

        return redirect()->route('apoteker.jenis.index')
            ->with('success', 'Jenis obat berhasil ditambahkan.');
    }

    public function edit(JenisObat $jenis)
    {
        return view('dashboard.apoteker.jenis.edit', compact('jenis'));
    }

    public function update(Request $request, JenisObat $jenis)
    {
        $validated = $request->validate([
            'jenis' => 'required|string|max:255|unique:jenis_obat,jenis,' . $jenis->id,
            'deskripsi_jenis' => 'required|string',
            'image_url' => 'nullable|image|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image_url')) {
            // Delete old image if exists
            if ($jenis->image_url) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($jenis->image_url);
            }
            $validated['image_url'] = $request->file('image_url')->store('jenis_obat', 'public');
        }

        $jenis->update($validated);

        return redirect()->route('apoteker.jenis.index')
            ->with('success', 'Jenis obat berhasil diperbarui.');
    }

    public function destroy(JenisObat $jenis)
    {
        JenisObat::destroy($jenis->id);
        return back()->with('success', 'Jenis obat berhasil dihapus.');
    }
}
