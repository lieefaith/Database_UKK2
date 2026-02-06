<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

         // Create admin user
        User::create([
            'name' => 'Admin Apotek',
            'email' => 'admin@apotek.com',
            'password' => Hash::make('password123'),
            'jabatan' => 'admin',
        ]);

        // Create pemilik
        User::create([
            'name' => 'Pemilik Apotek',
            'email' => 'pemilik@apotek.com',
            'password' => Hash::make('password123'),
            'jabatan' => 'pemilik',
        ]);

        // Create apoteker
        User::create([
            'name' => 'Apoteker',
            'email' => 'apoteker@apotek.com',
            'password' => Hash::make('password123'),
            'jabatan' => 'apoteker',
        ]);

        // Create kasir
        User::create([
            'name' => 'Kasir',
            'email' => 'kasir@apotek.com',
            'password' => Hash::make('password123'),
            'jabatan' => 'kasir',
        ]);

        // Create 
        User::create([
            'name' => 'Karyawan',
            'email' => 'karyawan@apotek.com',
            'password' => Hash::make('password123'),
            'jabatan' => 'karyawan',
        ]);

        $this->call([
            JenisObatSeeder::class,
            DistributorSeeder::class,
            MetodeBayarSeeder::class,
            JenisPengirimanSeeder::class,
            ObatSeeder::class,
            PelangganSeeder::class,
        ]);
    }
}
