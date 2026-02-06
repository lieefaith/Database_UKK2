<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;
    protected $table = 'obat';
    protected $fillable = [
        'id_jenis',
        'nama_obat',
        'harga_jual',
        'deskripsi_obat',
        'foto1',
        'foto2',
        'foto3',
        'stok',
    ];

    public function jenis(){
        return $this->belongsTo(JenisObat::class, 'id_jenis');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'id_obat');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_obat');
    }

    public function getLatestDistributorAttribute()
    {
        $latestPurchase = $this->detailPembelian()->latest()->first();
        return $latestPurchase ? $latestPurchase->pembelian->distributor : null;
    }
}
