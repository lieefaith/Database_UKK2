<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\JenisObat;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Obat::with('jenis');

        // Filter by jenis
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('id_jenis', $request->jenis);
        }

        // Search by nama (Case Insensitive for PostgreSQL)
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_obat', 'ilike', '%' . $request->search . '%');
        }

        // Stock Filter
        if ($request->has('stock')) {
            $stockFilters = $request->stock; // array
            $query->where(function ($q) use ($stockFilters) {
                if (in_array('aman', $stockFilters)) {
                    $q->orWhere('stok', '>=', 10);
                }
                if (in_array('rendah', $stockFilters)) {
                    $q->orWhere(function ($sq) {
                        $sq->where('stok', '<', 10)->where('stok', '>', 0);
                    });
                }
                if (in_array('habis', $stockFilters)) {
                    $q->orWhere('stok', '=', 0);
                }
            });
        } else {
            // Default: Hide out of stock / 0 stock if no filter selected? 
            // Usually we show available items by default unless specific filter is applied.
            // Requirement was: "yang search bar itu bikin supaya tidak sensitive case, terus yang status stok sama harga itu belum jalan. sama sort yang ada di pojok kanna itu belum jalan juga"
            // Let's default to showing all > 0 if no stock filter is active, OR show all including 0? 
            // In original code: ->where('stok', '>', 0);
            // Let's stick to showing active products (stok > 0) by default to avoid showing empty items unless requested?
            // Actually, if user wants to see "Habis", they check "Habis". If they check nothing, maybe show all or just available?
            // Let's default to >0 for now to keep it clean, but if filter present, respect it.
            // If NO filter is present, original code hid stock=0. Let's maintain that behavior unless "habis" is explicitly checked?
            // Wait, usually if no filter is checked, show everything (or everything available). 
            // Let's default to: If no filter provided, show ONLY available (stok > 0). If filter provided, follow filter.
            $query->where('stok', '>', 0);
        }

        // Price Filter
        if ($request->has('price') && $request->price != 'all') {
            switch ($request->price) {
                case 'low':
                    $query->where('harga_jual', '<', 50000);
                    break;
                case 'medium':
                    $query->whereBetween('harga_jual', [50000, 200000]);
                    break;
                case 'high':
                    $query->where('harga_jual', '>', 200000);
                    break;
            }
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('harga_jual', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('harga_jual', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('nama_obat', 'asc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = JenisObat::all();

        return view('front.products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Obat::with('jenis')->findOrFail($id);
        $relatedProducts = Obat::where('id_jenis', $product->id_jenis)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('front.products.show', compact('product', 'relatedProducts'));
    }
}
