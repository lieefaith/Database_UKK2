<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\JenisObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $query = Obat::with('jenis');

        // Search functionality (case-insensitive)
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(nama_obat) like ?', ["%{$search}%"])
                  ->orWhereHas('jenis', function($q) use ($search) {
                      $q->whereRaw('LOWER(jenis) like ?', ["%{$search}%"]);
                  });
            });
        }

        // Stock filter
        if ($request->filled('stok_filter')) {
            switch ($request->stok_filter) {
                case 'rendah':
                    $query->where('stok', '<', 10)->where('stok', '>', 0);
                    break;
                case 'habis':
                    $query->where('stok', '=', 0);
                    break;
                case 'tersedia':
                    $query->where('stok', '>=', 10);
                    break;
            }
        }

        $obat = $query->orderBy('created_at', 'desc')->paginate(25);

        $totalObat = Obat::count('*');
        $obatHampirHabis = Obat::where('stok', '<', 10, 'and')->count('*');
        $obatHabis = Obat::where('stok', '=', 0, 'and')->count('*');

        return view('dashboard.admin.obat.index', compact('obat', 'totalObat', 'obatHampirHabis', 'obatHabis'));
    }

    public function create()
    {
        $jenisObat = JenisObat::all();
        return view('dashboard.admin.obat.create', compact('jenisObat'));
    }

    public function store(Request $request)
    {
        // Sanitize input (remove dots from currency/number format)
        $request->merge([
            'harga_jual' => str_replace('.', '', $request->harga_jual),
            'stok' => str_replace('.', '', $request->stok),
        ]);

        $validated = $request->validate([
            'id_jenis' => 'required|exists:jenis_obat,id',
            'nama_obat' => 'required|string|max:255',
            'harga_jual' => 'required|numeric|min:0',
            'deskripsi_obat' => 'required|string',
            'stok' => 'required|integer|min:0',
            'foto1' => 'nullable|image|max:2048',
            'foto2' => 'nullable|image|max:2048',
            'foto3' => 'nullable|image|max:2048',
        ]);

        // Handle File Uploads
        if ($request->hasFile('foto1')) {
            $validated['foto1'] = $request->file('foto1')->store('obat', 'public');
        }
        if ($request->hasFile('foto2')) {
            $validated['foto2'] = $request->file('foto2')->store('obat', 'public');
        }
        if ($request->hasFile('foto3')) {
            $validated['foto3'] = $request->file('foto3')->store('obat', 'public');
        }

        Obat::create($validated);

        return redirect()->route('admin.obat.index')
            ->with('success', 'Obat berhasil ditambahkan.');
    }

    public function updateStok(Request $request, Obat $obat)
    {
        $request->validate([
            'stok' => 'required|integer|min:0',
            'keterangan' => 'required|string',
        ]);

        $oldStok = $obat->stok;
        $obat->update(['stok' => $request->stok]);

        // Log stok update (bisa dibuat tabel log_stok)

        return back()->with('success', "Stok berhasil diupdate dari $oldStok menjadi {$request->stok}");
    }

    public function show(Obat $obat)
    {
        return view('dashboard.admin.obat.show', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        $jenisObat = JenisObat::all();
        return view('dashboard.admin.obat.edit', compact('obat', 'jenisObat'));
    }

    public function update(Request $request, Obat $obat)
    {
        // Sanitize input
        $request->merge([
            'harga_jual' => str_replace('.', '', $request->harga_jual),
            'stok' => str_replace('.', '', $request->stok),
        ]);
        
        $validated = $request->validate([
            'id_jenis' => 'required|exists:jenis_obat,id',
            'nama_obat' => 'required|string|max:255',
            'harga_jual' => 'required|numeric|min:0',
            'deskripsi_obat' => 'required|string',
            'stok' => 'required|integer|min:0',
            'foto1' => 'nullable|image|max:2048',
            'foto2' => 'nullable|image|max:2048',
            'foto3' => 'nullable|image|max:2048',
        ]);

        // Handle File Uploads
        if ($request->hasFile('foto1')) {
            // Delete old image if exists
            if ($obat->foto1) Storage::disk('public')->delete($obat->foto1);
            $validated['foto1'] = $request->file('foto1')->store('obat', 'public');
        }
        if ($request->hasFile('foto2')) {
            if ($obat->foto2) Storage::disk('public')->delete($obat->foto2);
            $validated['foto2'] = $request->file('foto2')->store('obat', 'public');
        }
        if ($request->hasFile('foto3')) {
            if ($obat->foto3) Storage::disk('public')->delete($obat->foto3);
            $validated['foto3'] = $request->file('foto3')->store('obat', 'public');
        }

        $obat->update($validated);

        return redirect()->route('admin.obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        Obat::destroy($obat->id);
        return back()->with('success', 'Data obat berhasil dihapus.');
    }
}
