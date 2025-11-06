<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_produk' => fake()->word(),
            'kode_produk' => strtoupper(fake()->bothify('PRD-###')),
            'kategori' => fake()->randomElement(['Makanan','Minuman','Elektronik','Pakaian']),
            'satuan' => fake()->randomElement(['pcs','box','kg','liter']),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
