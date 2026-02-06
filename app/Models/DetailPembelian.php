<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    use HasFactory;

    protected $table = 'detail_pembelian';

    protected $fillable = [
        'id_obat',
        'id_pembelian',
        'jumlah_beli',
        'harga_beli',
        'sub_total',
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'sub_total' => 'decimal:2',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class, 'id_pembelian');
    }
}
