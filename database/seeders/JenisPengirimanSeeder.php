<?php

namespace Database\Seeders;

use App\Models\JenisPengiriman;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JenisPengirimanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['jenis' => 'regular', 'nama_ekspedisi' => 'JNE Regular'],
            ['jenis' => 'sameday', 'nama_ekspedisi' => 'Gojek Sameday'],
            ['jenis' => 'kargo', 'nama_ekspedisi' => 'JNE Kargo'],
            ['jenis' => 'ekonomi', 'nama_ekspedisi' => 'SiCepat Halu'],
            ['jenis' => 'standar', 'nama_ekspedisi' => 'J&T Standar'],
            ['jenis' => 'standar', 'nama_ekspedisi' => 'Ambil di Toko'],
        ];

        foreach ($data as $item) {
            JenisPengiriman::updateOrCreate(
                ['nama_ekspedisi' => $item['nama_ekspedisi']],
                $item
            );
            
            // Cleanup old name if exists
            if ($item['nama_ekspedisi'] === 'Ambil di Toko') {
                JenisPengiriman::where('nama_ekspedisi', 'Kasir')->delete();
            }
        }
    }
}
