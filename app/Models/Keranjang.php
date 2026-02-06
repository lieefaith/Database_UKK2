<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keranjang extends Model
{
    use HasFactory;
    protected $table = 'keranjang';
    protected $fillable = [
        'id_obat',
        'id_pelanggan',
        'jumlah_order',
        'harga',
        'subtotal'
    ];

    public function obat() {
        return $this->belongsTo(Obat::class, 'id_obat');
    }

    public function pelanggan() {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }
}
