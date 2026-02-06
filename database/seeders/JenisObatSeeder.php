<?php

namespace Database\Seeders;

use App\Models\JenisObat;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class JenisObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Tablet',
            'Sirup',
            'Kapsul',
            'Salep',
            'Alat Kesehatan',
            'Suntik',
            'Tetes Mata',
            'Inhaler'
        ];

        foreach ($data as $jenis) {
            JenisObat::create([
                'jenis' => $jenis,
                'deskripsi_jenis' => 'Obat jenis ' . $jenis,
            ]);
        }
    }
}
