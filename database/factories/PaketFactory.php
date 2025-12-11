<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Paket>
 */
class PaketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nama_paket' => $this->faker->sentence(3),
            'jenis_paket' => $this->faker->randomElement(['umroh', 'haji']),
            'harga' => $this->faker->numberBetween(20000000, 50000000),
            'durasi' => $this->faker->numberBetween(7, 14) . ' Hari ' . $this->faker->numberBetween(6, 13) . ' Malam',
            'keberangkatan' => $this->faker->date(),
            'kuota' => $this->faker->numberBetween(20, 50),
            'tersedia' => $this->faker->numberBetween(0, 20),
            'deskripsi' => $this->faker->paragraph(),
            'fasilitas' => json_encode([$this->faker->sentence(), $this->faker->sentence(), $this->faker->sentence()]),
            'status' => $this->faker->randomElement(['aktif', 'nonaktif']),
        ];
    }
}