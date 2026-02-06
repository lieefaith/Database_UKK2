<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pelangganData = [
            [
                'nama_pelanggan' => 'Pelanggan Offline',
                'email' => 'pelangganoffline@apotek.com',
                'no_telp' => '081234567890',
                'alamat1' => 'Jl. Kebon Jeruk No. 15',
                'kota1' => 'Jakarta Barat',
                'propinsi1' => 'DKI Jakarta',
                'kodepos1' => '11530',
            ],
            [
                'nama_pelanggan' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'no_telp' => '081234567890',
                'alamat1' => 'Jl. Kebon Jeruk No. 15',
                'kota1' => 'Jakarta Barat',
                'propinsi1' => 'DKI Jakarta',
                'kodepos1' => '11530',
            ],
            [
                'nama_pelanggan' => 'Siti Aminah',
                'email' => 'siti.aminah@example.com',
                'no_telp' => '081345678901',
                'alamat1' => 'Jl. Dago No. 88',
                'kota1' => 'Bandung',
                'propinsi1' => 'Jawa Barat',
                'kodepos1' => '40135',
            ],
            [
                'nama_pelanggan' => 'Andi Wijaya',
                'email' => 'andi.wijaya@example.com',
                'no_telp' => '081123456789',
                'alamat1' => 'Jl. Pemuda No. 45',
                'kota1' => 'Surabaya',
                'propinsi1' => 'Jawa Timur',
                'kodepos1' => '60271',
            ],
            [
                'nama_pelanggan' => 'Dewi Sartika',
                'email' => 'dewi.sartika@example.com',
                'no_telp' => '085678901234',
                'alamat1' => 'Jl. Malioboro No. 12',
                'kota1' => 'Yogyakarta',
                'propinsi1' => 'DI Yogyakarta',
                'kodepos1' => '55213',
            ],
            [
                'nama_pelanggan' => 'Eko Prasetyo',
                'email' => 'eko.prasetyo@example.com',
                'no_telp' => '081987654321',
                'alamat1' => 'Jl. Gajah Mada No. 99',
                'kota1' => 'Semarang',
                'propinsi1' => 'Jawa Tengah',
                'kodepos1' => '50134',
            ],
            [
                'nama_pelanggan' => 'Rina Wati',
                'email' => 'rina.wati@example.com',
                'no_telp' => '082123456789',
                'alamat1' => 'Jl. Sudirman No. 50',
                'kota1' => 'Medan',
                'propinsi1' => 'Sumatera Utara',
                'kodepos1' => '20151',
            ],
            [
                'nama_pelanggan' => 'Agus Setiawan',
                'email' => 'agus.setiawan@example.com',
                'no_telp' => '081298765432',
                'alamat1' => 'Jl. Ahmad Yani No. 20',
                'kota1' => 'Makassar',
                'propinsi1' => 'Sulawesi Selatan',
                'kodepos1' => '90111',
            ],
            [
                'nama_pelanggan' => 'Maya Sari',
                'email' => 'maya.sari@example.com',
                'no_telp' => '087812345678',
                'alamat1' => 'Jl. Teuku Umar No. 10',
                'kota1' => 'Denpasar',
                'propinsi1' => 'Bali',
                'kodepos1' => '80113',
            ],
            [
                'nama_pelanggan' => 'Doni Saputra',
                'email' => 'doni.saputra@example.com',
                'no_telp' => '085234567890',
                'alamat1' => 'Jl. Pahlawan No. 7',
                'kota1' => 'Balikpapan',
                'propinsi1' => 'Kalimantan Timur',
                'kodepos1' => '76113',
            ],
            [
                'nama_pelanggan' => 'Sari Indah',
                'email' => 'sari.indah@example.com',
                'no_telp' => '089654321098',
                'alamat1' => 'Jl. Cendrawasih No. 5',
                'kota1' => 'Jayapura',
                'propinsi1' => 'Papua',
                'kodepos1' => '99111',
            ],
        ];

        foreach ($pelangganData as $data) {
            Pelanggan::create(array_merge($data, [
                'katakunci' => Hash::make('password123'),
                'alamat2' => null,
                'kota2' => null,
                'propinsi2' => null,
                'kodepos2' => null,
                'alamat3' => null,
                'kota3' => null,
                'propinsi3' => null,
                'kodepos3' => null,
            ]));
        }
    }
}
