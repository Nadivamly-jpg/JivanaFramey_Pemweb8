<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FrameFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $kategori = $this->faker->randomElement([
            'Cute',
            'Estetik',
            'Floral'
        ]);

        return [
            'nama_frame' => $this->faker->words(2, true),
            'kategori' => $kategori,
            'gambar' => null,
            'deskripsi' => $this->faker->sentence(10),
        ];
    }
}