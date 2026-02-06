<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\JenisPengiriman;
use App\Models\MetodeBayar;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        
        $cartItems = Keranjang::with('obat')
            ->where('id_pelanggan', '=', $pelanggan->id, 'and')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('pelanggan.cart.index')
                ->with('error', 'Keranjang belanja kosong.');
        }

        $totalBelanja = $cartItems->sum('subtotal');
        $jenisPengiriman = JenisPengiriman::all();
        // Exclude 'Tunai' from customer checkout
        $metodeBayar = MetodeBayar::all();

        // Biaya tambahan
        $biayaApp = 2000;
        
        // Define shipping costs for frontend
        $shippingCosts = [
            'sameday' => 20000,
            'regular' => 10000,
            'ekonomi' => 5000,
            'kargo' => 15000, 
            'standar' => 12000
        ];

        // Initial values (default to 0 or first option)
        $ongkosKirim = 0; 
        $grandTotal = $totalBelanja + $biayaApp;

        return view('pelanggan.checkout.index', compact(
            'cartItems', 
            'totalBelanja', 
            'jenisPengiriman', 
            'metodeBayar',
            'ongkosKirim',
            'biayaApp',
            'grandTotal',
            'shippingCosts'
        ));
    }

    public function store(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('Checkout store hit', $request->all());

        $request->validate([
            'id_jenis_kiriman' => 'required|exists:jenis_pengiriman,id',
            'id_metode_pembayaran' => 'required|exists:metode_bayar,id',
            'alamat_pengiriman' => 'required', // Radio button selected
            'alamat_baru' => 'required_if:alamat_pengiriman,new', // Required only if new address selected
            'foto_resep' => 'nullable|image|max:2048',
        ]);

        $pelanggan = Auth::guard('pelanggan')->user();
        
        // Determine final address
        $alamatFinal = $request->alamat_pengiriman;
        if ($alamatFinal == 'new') {
            $alamatFinal = $request->alamat_baru;
        }
        
        $cartItems = Keranjang::with('obat')
            ->where('id_pelanggan', '=', $pelanggan->id, 'and')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('pelanggan.cart.index')
                ->with('error', 'Keranjang belanja kosong.');
        }

        DB::beginTransaction();
        try {
            $totalBelanja = $cartItems->sum('subtotal');
            $jenisPengiriman = JenisPengiriman::find($request->id_jenis_kiriman, ['*']);
            
            // Hitung ongkir berdasarkan jenis layanan
            $ongkosKirim = 0;
            switch($jenisPengiriman->jenis) {
                case 'sameday': $ongkosKirim = 20000; break;
                case 'regular': $ongkosKirim = 10000; break;
                case 'ekonomi': $ongkosKirim = 5000; break;
                case 'kargo': $ongkosKirim = 15000; break;
                default: $ongkosKirim = 12000; break;
            } 
            
            // Override: Ambil di Toko is always Free
            if ($jenisPengiriman->nama_ekspedisi === 'Ambil di Toko') {
                $ongkosKirim = 0;
            }
            
            $biayaApp = 2000;
            $totalBayar = $totalBelanja + $ongkosKirim + $biayaApp;

            // Validation: Payment Method Logic
            $metodeBayar = MetodeBayar::find($request->id_metode_pembayaran);
            
            if ($jenisPengiriman->nama_ekspedisi === 'Ambil di Toko') {
                // Pickup: MUST be Tunai (Strict)
                if (stripos($metodeBayar->metode_pembayaran, 'Tunai') === false) {
                   throw new \Exception("Untuk Ambil di Toko, metode pembayaran wajib Tunai (Bayar di Kasir).");
                }
            } else {
                // Delivery: Forbidden 'Tunai'
                if (stripos($metodeBayar->metode_pembayaran, 'Tunai') !== false) {
                    throw new \Exception("Metode pembayaran Tunai hanya tersedia untuk opsi Ambil di Toko.");
                }
            }

            // Handle Prescription Upload
            $urlResep = null;
            if ($request->hasFile('foto_resep')) {
                $urlResep = $request->file('foto_resep')->store('resep', 'public');
            }

            // Create Penjualan
            $penjualan = Penjualan::create([
                'id_pelanggan' => $pelanggan->id,
                'id_metode_pembayaran' => $request->id_metode_pembayaran,
                'id_jenis_kiriman' => $request->id_jenis_kiriman,
                'tgl_penjualan' => now(),
                'url_resep' => $urlResep,
                'total_bayar' => $totalBayar,
                'status_order' => 'Menunggu Konfirmasi', // Default status
                'ongkos_kirim' => $ongkosKirim,
                'biaya_app' => $biayaApp,
            ]);

            // Create Pengiriman Record (Initial Status)
            \App\Models\Pengiriman::create([
                'id_penjualan' => $penjualan->id,
                'no_invoice' => 'INV-' . str_pad($penjualan->id, 6, '0', STR_PAD_LEFT),
                'tgl_kirim' => now(), // Scheduled now
                'status_kirim' => 'Sedang dikirim', // Or 'Diproses'
                'nama_kurir' => '-', // Assigned later
                'telpon_kurir' => '-',
                'keterangan' => 'Alamat: ' . $alamatFinal,
            ]);

            // Create Details & Update Stock
            foreach ($cartItems as $item) {
                if ($item->obat->stok < $item->jumlah_order) {
                    throw new \Exception("Stok {$item->obat->nama_obat} tidak mencukupi.");
                }

                DetailPenjualan::create([
                    'id_penjualan' => $penjualan->id,
                    'id_obat' => $item->id_obat,
                    'jumlah_beli' => $item->jumlah_order,
                    'harga_beli' => $item->harga,
                    'subtotal' => $item->subtotal,
                ]);

                // Reduce Stock
                $item->obat->decrement('stok', $item->jumlah_order, []);
            }

            // Clear Cart
            Keranjang::where('id_pelanggan', '=', $pelanggan->id, 'and')->delete();
            
            DB::commit();

            return redirect()->route('pelanggan.orders.index')
                ->with('success', 'Pesanan berhasil dibuat! Silakan cek status pesanan Anda.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Checkout failed: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
