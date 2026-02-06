<?php

namespace Database\Seeders;

use App\Models\MetodeBayar;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MetodeBayarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['metode_pembayaran' => 'Tunai', 'tempat_bayar' => 'Kasir'],
            ['metode_pembayaran' => 'Transfer Bank', 'tempat_bayar' => 'BCA'],
            ['metode_pembayaran' => 'Transfer Bank', 'tempat_bayar' => 'Mandiri'],
            ['metode_pembayaran' => 'Transfer Bank', 'tempat_bayar' => 'BRI'],
            ['metode_pembayaran' => 'E-Wallet', 'tempat_bayar' => 'Gopay'],
            ['metode_pembayaran' => 'E-Wallet', 'tempat_bayar' => 'OVO'],
            ['metode_pembayaran' => 'E-Wallet', 'tempat_bayar' => 'Dana'],
        ];

        foreach ($data as $item) {
            MetodeBayar::create($item);
        }
    }
}
