<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    use HasFactory;
    protected $table = 'detail_penjualan';
    protected $fillable = [
        'id_obat',
        'id_penjualan',
        'jumlah_beli',
        'harga_beli',
        'subtotal',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'subtotal' => 'decimal:2'
    ];

    public function Obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }

    public function Penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }
}
