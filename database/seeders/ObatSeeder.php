<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $obats = [
            // 1. Tablet
            ['nama_obat' => 'Paracetamol 500mg', 'id_jenis' => 1, 'harga_jual' => 5000, 'stok' => 100, 'deskripsi_obat' => 'Obat penurun demam dan pereda nyeri ringan.'],
            ['nama_obat' => 'Amoxicillin 500mg', 'id_jenis' => 1, 'harga_jual' => 12000, 'stok' => 50, 'deskripsi_obat' => 'Antibiotik untuk infeksi bakteri.'],
            ['nama_obat' => 'Bodrex Sakit Kepala', 'id_jenis' => 1, 'harga_jual' => 3000, 'stok' => 200, 'deskripsi_obat' => 'Meredakan sakit kepala dan demam.'],
            ['nama_obat' => 'Oskadon', 'id_jenis' => 1, 'harga_jual' => 2500, 'stok' => 150, 'deskripsi_obat' => 'Obat sakit kepala dan nyeri otot.'],
            ['nama_obat' => 'Promag Tablet', 'id_jenis' => 1, 'harga_jual' => 8000, 'stok' => 100, 'deskripsi_obat' => 'Obat maag dan kembung.'],
            ['nama_obat' => 'Sangobion', 'id_jenis' => 1, 'harga_jual' => 15000, 'stok' => 80, 'deskripsi_obat' => 'Suplemen penambah darah.'],
            ['nama_obat' => 'Neurobion Forte', 'id_jenis' => 1, 'harga_jual' => 35000, 'stok' => 60, 'deskripsi_obat' => 'Vitamin neurotropik untuk kesehatan saraf.'],
            ['nama_obat' => 'Decolgen', 'id_jenis' => 1, 'harga_jual' => 4000, 'stok' => 120, 'deskripsi_obat' => 'Meredakan gejala flu dan batuk.'],
            ['nama_obat' => 'Procold', 'id_jenis' => 1, 'harga_jual' => 3500, 'stok' => 130, 'deskripsi_obat' => 'Obat flu.'],
            ['nama_obat' => 'Antimo', 'id_jenis' => 1, 'harga_jual' => 5000, 'stok' => 100, 'deskripsi_obat' => 'Mencegah mabuk perjalanan.'],
            ['nama_obat' => 'Cataflam 50mg', 'id_jenis' => 1, 'harga_jual' => 75000, 'stok' => 40, 'deskripsi_obat' => 'Pereda nyeri dan peradangan.'],
            ['nama_obat' => 'Ponstan 500mg', 'id_jenis' => 1, 'harga_jual' => 40000, 'stok' => 45, 'deskripsi_obat' => 'Meredakan nyeri sakit gigi.'],
            ['nama_obat' => 'Mefinal 500mg', 'id_jenis' => 1, 'harga_jual' => 18000, 'stok' => 60, 'deskripsi_obat' => 'Asam mefenamat pereda nyeri.'],
            ['nama_obat' => 'Panadol Biru', 'id_jenis' => 1, 'harga_jual' => 11000, 'stok' => 90, 'deskripsi_obat' => 'Paracetamol yang lembut di lambung.'],
            ['nama_obat' => 'Panadol Merah', 'id_jenis' => 1, 'harga_jual' => 12000, 'stok' => 85, 'deskripsi_obat' => 'Paracetamol ekstra untuk nyeri tak tertahankan.'],

            // 2. Sirup
            ['nama_obat' => 'OBH Combi Batuk Berdahak', 'id_jenis' => 2, 'harga_jual' => 18000, 'stok' => 50, 'deskripsi_obat' => 'Obat batuk hitam.'],
            ['nama_obat' => 'Siladex Mucolytic', 'id_jenis' => 2, 'harga_jual' => 22000, 'stok' => 40, 'deskripsi_obat' => 'Pengencer dahak.'],
            ['nama_obat' => 'Termorex Sirup', 'id_jenis' => 2, 'harga_jual' => 15000, 'stok' => 60, 'deskripsi_obat' => 'Penurun panas anak.'],
            ['nama_obat' => 'Tempra Sirup', 'id_jenis' => 2, 'harga_jual' => 35000, 'stok' => 55, 'deskripsi_obat' => 'Paracetamol sirup untuk anak.'],
            ['nama_obat' => 'Hufagrip Flu & Batuk', 'id_jenis' => 2, 'harga_jual' => 20000, 'stok' => 70, 'deskripsi_obat' => 'Obat flu dan batuk anak.'],
            ['nama_obat' => 'Sanmol Sirup', 'id_jenis' => 2, 'harga_jual' => 19000, 'stok' => 65, 'deskripsi_obat' => 'Penurun demam dan pereda nyeri.'],
            ['nama_obat' => 'Mylanta Cair', 'id_jenis' => 2, 'harga_jual' => 45000, 'stok' => 30, 'deskripsi_obat' => 'Pereda sakit maag cair.'],
            ['nama_obat' => 'Polysilane Suspensi', 'id_jenis' => 2, 'harga_jual' => 38000, 'stok' => 35, 'deskripsi_obat' => 'Obat lambung.'],
            ['nama_obat' => 'Komix Jeruk Nipis', 'id_jenis' => 2, 'harga_jual' => 2000, 'stok' => 200, 'deskripsi_obat' => 'Obat batuk sachet.'],
            ['nama_obat' => 'Woods Peppermint', 'id_jenis' => 2, 'harga_jual' => 26000, 'stok' => 40, 'deskripsi_obat' => 'Ekspektoran batuk.'],

            // 3. Kapsul
            ['nama_obat' => 'Natur E 100 IU', 'id_jenis' => 3, 'harga_jual' => 25000, 'stok' => 50, 'deskripsi_obat' => 'Suplemen vitamin E untuk kulit.'],
            ['nama_obat' => 'Diapet Kapsul', 'id_jenis' => 3, 'harga_jual' => 4500, 'stok' => 100, 'deskripsi_obat' => 'Obat diare dari bahan alami.'],
            ['nama_obat' => 'Omeprazole 20mg', 'id_jenis' => 3, 'harga_jual' => 15000, 'stok' => 60, 'deskripsi_obat' => 'Obat asam lambung.'],
            ['nama_obat' => 'Super Tetra', 'id_jenis' => 3, 'harga_jual' => 12000, 'stok' => 45, 'deskripsi_obat' => 'Antibiotik tetracycline.'],
            ['nama_obat' => 'Incitin', 'id_jenis' => 3, 'harga_jual' => 3000, 'stok' => 80, 'deskripsi_obat' => 'Antihistamin untuk alergi.'],

            // 4. Salep
            ['nama_obat' => 'Kalpanax Salep', 'id_jenis' => 4, 'harga_jual' => 12000, 'stok' => 50, 'deskripsi_obat' => 'Obat jamur kulit.'],
            ['nama_obat' => 'Bioplacenton', 'id_jenis' => 4, 'harga_jual' => 25000, 'stok' => 40, 'deskripsi_obat' => 'Salep luka bakar.'],
            ['nama_obat' => 'Betason N', 'id_jenis' => 4, 'harga_jual' => 15000, 'stok' => 35, 'deskripsi_obat' => 'Krim kortikosteroid.'],
            ['nama_obat' => 'Acyclovir Krim', 'id_jenis' => 4, 'harga_jual' => 10000, 'stok' => 45, 'deskripsi_obat' => 'Salep antivirus herpes.'],
            ['nama_obat' => 'Counterpain 30g', 'id_jenis' => 4, 'harga_jual' => 45000, 'stok' => 60, 'deskripsi_obat' => 'Krim pereda nyeri otot.'],
            ['nama_obat' => 'Salep 88', 'id_jenis' => 4, 'harga_jual' => 11000, 'stok' => 70, 'deskripsi_obat' => 'Obat kudis dan kurap.'],
            ['nama_obat' => 'Thrombophob Gel', 'id_jenis' => 4, 'harga_jual' => 55000, 'stok' => 25, 'deskripsi_obat' => 'Gel heparin untuk memar.'],

            // 5. Alat Kesehatan
            ['nama_obat' => 'Hansaplast Plester', 'id_jenis' => 5, 'harga_jual' => 5000, 'stok' => 200, 'deskripsi_obat' => 'Plester luka.'],
            ['nama_obat' => 'Masker Sensi 3 Ply', 'id_jenis' => 5, 'harga_jual' => 25000, 'stok' => 100, 'deskripsi_obat' => 'Masker medis sekali pakai.'],
            ['nama_obat' => 'Thermometer Digital', 'id_jenis' => 5, 'harga_jual' => 35000, 'stok' => 30, 'deskripsi_obat' => 'Alat pengukur suhu tubuh.'],
            ['nama_obat' => 'Kasa Steril', 'id_jenis' => 5, 'harga_jual' => 7000, 'stok' => 80, 'deskripsi_obat' => 'Kasa pembalut luka.'],
            ['nama_obat' => 'Betadine Antiseptic 30ml', 'id_jenis' => 5, 'harga_jual' => 25000, 'stok' => 60, 'deskripsi_obat' => 'Cairan antiseptik luka.'],

            // 6. Suntik
            // (Keeping fewer examples as they are specific)
            ['nama_obat' => 'Vitamin C Injeksi', 'id_jenis' => 6, 'harga_jual' => 15000, 'stok' => 50, 'deskripsi_obat' => 'Vitamin C ampul.'],

            // 7. Tetes Mata
            ['nama_obat' => 'Insto Regular', 'id_jenis' => 7, 'harga_jual' => 15000, 'stok' => 100, 'deskripsi_obat' => 'Meredakan iritasi mata ringan.'],
            ['nama_obat' => 'Visine', 'id_jenis' => 7, 'harga_jual' => 20000, 'stok' => 80, 'deskripsi_obat' => 'Obat mata merah.'],
            ['nama_obat' => 'Rohto Cool', 'id_jenis' => 7, 'harga_jual' => 18000, 'stok' => 75, 'deskripsi_obat' => 'Tetes mata dengan sensasi dingin.'],
            ['nama_obat' => 'Cendo Xitrol', 'id_jenis' => 7, 'harga_jual' => 35000, 'stok' => 40, 'deskripsi_obat' => 'Tetes mata antibiotik dan kortikosteroid.'],

            // 8. Inhaler
            ['nama_obat' => 'Vicks Inhaler', 'id_jenis' => 8, 'harga_jual' => 18000, 'stok' => 60, 'deskripsi_obat' => 'Pelega hidung tersumbat.'],
            ['nama_obat' => 'Ventolin Inhaler', 'id_jenis' => 8, 'harga_jual' => 150000, 'stok' => 20, 'deskripsi_obat' => 'Obat asma inhalasi.'],

        ];

        foreach ($obats as $obat) {
            Obat::create([
                'id_jenis' => $obat['id_jenis'],
                'nama_obat' => $obat['nama_obat'],
                'harga_jual' => $obat['harga_jual'],
                'deskripsi_obat' => $obat['deskripsi_obat'],
                'stok' => $obat['stok'],
                'foto1' => null, 
                'foto2' => null, 
                'foto3' => null, 
            ]);
        }
    }
}
