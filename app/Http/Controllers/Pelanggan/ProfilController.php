<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        return view('pelanggan.profil.index', compact('pelanggan'));
    }

    public function update(Request $request)
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
            'foto' => 'nullable|image|max:2048',
            'url_ktp' => 'nullable|image|max:2048',
        ]);

        $data = [
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_telp' => $request->no_telp,
        ];

        if ($request->filled('password')) {
            $data['katakunci'] = Hash::make($request->password);
        }

        // Handle profile photo upload
        if ($request->hasFile('foto')) {
            // Delete old photo if exists
            if ($pelanggan->foto) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($pelanggan->foto);
            }
            $data['foto'] = $request->file('foto')->store('pelanggan/foto', 'public');
        }

        // Handle KTP upload
        if ($request->hasFile('url_ktp')) {
            // Delete old KTP if exists
            if ($pelanggan->url_ktp) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($pelanggan->url_ktp);
            }
            $data['url_ktp'] = $request->file('url_ktp')->store('pelanggan/ktp', 'public');
        }

        $pelanggan->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
