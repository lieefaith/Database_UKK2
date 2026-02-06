<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Pelanggan extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'nama_pelanggan',
        'email',
        'katakunci',
        'no_telp',
        'alamat1', 'kota1', 'propinsi1', 'kodepos1',
        'alamat2', 'kota2', 'propinsi2', 'kodepos2',
        'alamat3', 'kota3', 'propinsi3', 'kodepos3',
        'foto', 'url_ktp'
    ];

    protected $hidden = [
        'katakunci',
    ];

    protected function casts(): array
    {
        return [
            'katakunci' => 'hashed',
        ];
    }

    // Relationship
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_pelanggan');
    }

    public function keranjang()
    {
        return $this->hasMany(Keranjang::class, 'id_pelanggan');
    }

    // Authentication methods
    public function getAuthPassword()
    {
        return $this->katakunci;
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }
}