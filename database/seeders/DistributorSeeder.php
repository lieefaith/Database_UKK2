<?php

namespace Database\Seeders;

use App\Models\Distributor;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DistributorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $distributors = [
            [
                'nama_distributor' => 'PT Kimia Farma Trading & Distribution',
                'telepon' => '021-12345678',
                'alamat' => 'Jl. Budi Utomo No. 1, Jakarta Pusat'
            ],
            [
                'nama_distributor' => 'PT Anugrah Pharmindo Lestari',
                'telepon' => '021-87654321',
                'alamat' => 'Jl. Pulogadung No. 23, Kawasan Industri Pulogadung, Jakarta Timur'
            ],
            [
                'nama_distributor' => 'PT Enseval Putera Megatrading Tbk',
                'telepon' => '021-4609876',
                'alamat' => 'Jl. Pulo Lentut No. 10, Kawasan Industri Pulogadung, Jakarta Timur'
            ],
            [
                'nama_distributor' => 'PT Bina San Prima',
                'telepon' => '022-5432109',
                'alamat' => 'Jl. Soekarno Hatta No. 456, Bandung'
            ],
            [
                'nama_distributor' => 'PT Mensa Bina Sukses',
                'telepon' => '021-5556667',
                'alamat' => 'Jl. Pulo Kambing II No. 26, Kawasan Industri Pulogadung, Jakarta Timur'
            ],
            [
                'nama_distributor' => 'PT Parit Padang Global',
                'telepon' => '021-9876543',
                'alamat' => 'Jl. Rawa Gelam V No. 1, Kawasan Industri Pulogadung, Jakarta Timur'
            ],
            [
                'nama_distributor' => 'PT Dos Ni Roha',
                'telepon' => '021-3334445',
                'alamat' => 'Jl. Letjen Haryono MT No. 34, Jakarta Selatan'
            ],
            [
                'nama_distributor' => 'PT Antar Mitra Sembada',
                'telepon' => '021-7778889',
                'alamat' => 'Jl. Pos Pengumben Raya No. 12, Jakarta Barat'
            ],
            [
                'nama_distributor' => 'PT Millenium Pharmacon International Tbk',
                'telepon' => '021-2223334',
                'alamat' => 'Jl. Panaragan Kidul No. 1, Bogor'
            ],
            [
                'nama_distributor' => 'PT Kebayoran Pharma',
                'telepon' => '021-6667778',
                'alamat' => 'Jl. Melawai Raya No. 6, Jakarta Selatan'
            ],
        ];

        foreach ($distributors as $distributor) {
            Distributor::create($distributor);
        }
    }
}
