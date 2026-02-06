<?php

namespace Database\Factories;

use App\Models\JenisObat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Obat>
 */
class ObatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Assuming JenisObat seeder runs first and creates IDs 1-8
            'id_jenis' => $this->faker->numberBetween(1, 8), 
            'nama_obat' => $this->faker->words(3, true),
            'harga_jual' => $this->faker->numberBetween(5000, 500000),
            'deskripsi_obat' => $this->faker->paragraph(),
            'stok' => $this->faker->numberBetween(0, 100),
            'foto1' => null, // Or use faker->imageUrl() if you want
            'foto2' => null,
            'foto3' => null,
        ];
    }
}
