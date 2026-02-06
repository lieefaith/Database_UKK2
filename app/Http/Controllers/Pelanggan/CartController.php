<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $cartItems = Keranjang::with('obat')
            ->where('id_pelanggan', $pelanggan->id)
            ->get();

        $total = $cartItems->sum('subtotal');

        return view('pelanggan.cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $obat = Obat::findOrFail($id);
        $pelanggan = Auth::guard('pelanggan')->user();

        // Cek apakah sudah ada di keranjang
        $cartItem = Keranjang::where('id_obat', $id)
            ->where('id_pelanggan', $pelanggan->id)
            ->first();

        if ($cartItem) {
            $cartItem->jumlah_order += $request->jumlah;
            $cartItem->subtotal = $cartItem->jumlah_order * $cartItem->harga;
            $cartItem->save();
        } else {
            Keranjang::create([
                'id_obat' => $id,
                'id_pelanggan' => $pelanggan->id,
                'jumlah_order' => $request->jumlah,
                'harga' => $obat->harga_jual,
                'subtotal' => $obat->harga_jual * $request->jumlah,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $pelanggan = Auth::guard('pelanggan')->user();

        $cartItem = Keranjang::where('id', $id)
            ->where('id_pelanggan', $pelanggan->id)
            ->firstOrFail();

        $cartItem->jumlah_order = $request->jumlah;
        $cartItem->subtotal = $cartItem->harga * $request->jumlah;
        $cartItem->save();

        return response()->json([
            'success' => true,
            'subtotal' => number_format($cartItem->subtotal, 0, ',', '.'),
            'total' => number_format($this->getCartTotal(), 0, ',', '.'),
        ]);
    }

    public function destroy($id)
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        $cartItem = Keranjang::where('id', $id)
            ->where('id_pelanggan', $pelanggan->id)
            ->firstOrFail();

        $cartItem->delete();

        return redirect()->back()
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    private function getCartTotal()
    {
        $pelanggan = Auth::guard('pelanggan')->user();

        return Keranjang::where('id_pelanggan', $pelanggan->id)
            ->sum('subtotal');
    }
}
