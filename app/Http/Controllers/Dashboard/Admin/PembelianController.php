<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use App\Models\Obat;
use App\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelian = Pembelian::with(['distributor'])
            ->withCount('detail_pembelian')
            ->latest('tgl_pembelian')
            ->latest('created_at')
            ->paginate(25);
            
        return view('dashboard.admin.pembelian.index', compact('pembelian'));
    }

    public function create()
    {
        $obat = Obat::orderBy('nama_obat', 'asc')->get();
        $distributor = Distributor::all();

        return view('dashboard.admin.pembelian.create', compact('obat', 'distributor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_distributor' => 'required|exists:distributor,id',
            'items' => 'required|array',
            'items.*.id_obat' => 'required|exists:obat,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Generate invoice number
            $invoiceNo = 'PO-' . date('Ymd') . '-' . str_pad(Pembelian::count() + 1, 4, '0', STR_PAD_LEFT);

            // Create Pembelian
            $pembelian = Pembelian::create([
                'id_distributor' => $request->id_distributor,
                'nonota' => $invoiceNo,
                'tgl_pembelian' => now(),
                'total_bayar' => 0, 
            ]);

            $totalBayar = 0;

            // Create Detail Pembelian
            foreach ($request->items as $item) {
                $subtotal = $item['jumlah'] * $item['harga'];
                $totalBayar += $subtotal;

                DB::table('detail_pembelian')->insert([
                    'id_pembelian' => $pembelian->id,
                    'id_obat' => $item['id_obat'],
                    'jumlah_beli' => $item['jumlah'],
                    'harga_beli' => $item['harga'],
                    'sub_total' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                // Update stock directly (Instant-in)
                Obat::where('id', $item['id_obat'])->increment('stok', $item['jumlah']);
            }

            // Update total bayar
            $pembelian->update(['total_bayar' => $totalBayar]);

            DB::commit();

            return redirect()->route('admin.pembelian.index')
                ->with('success', 'Purchase order berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load(['distributor', 'detail_pembelian.obat']);
        return view('dashboard.admin.pembelian.show', compact('pembelian'));
    }

    public function destroy(Pembelian $pembelian)
    {
        // Cascade delete will handle details if configured in migration
        // But let's check migration. 
        // 2026_01_13_062031_create_detail_pembelian_table.php: onDelete('cascade') -> YES.
        
        $pembelian->delete();
        return back()->with('success', 'Data pembelian berhasil dihapus.');
    }
}
