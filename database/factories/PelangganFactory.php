<?php

namespace Database\Factories;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pelanggan>
 */
class PelangganFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_pelanggan' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'katakunci' => Hash::make('password123'),
            'no_telp' => $this->faker->phoneNumber(),
            'alamat1' => $this->faker->streetAddress(),
            'kota1' => $this->faker->city(),
            'propinsi1' => $this->faker->state(),
            'kodepos1' => $this->faker->postcode(),
            // Leave minimal mandatory fields populated, simplify optional ones or randomize them occasionally
            'alamat2' => $this->faker->optional()->streetAddress(),
            'kota2' => $this->faker->optional()->city(),
            'propinsi2' => $this->faker->optional()->state(),
            'kodepos2' => $this->faker->optional()->postcode(),
            'alamat3' => null,
            'kota3' => null,
            'propinsi3' => null,
            'kodepos3' => null,
        ];
    }
}
