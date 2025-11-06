<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\ProductLocation;

class MutationFactory extends Factory
{
    public function definition(): array
    {
        $jenis = fake()->randomElement(['in','out']);
        $jumlah = fake()->numberBetween(1, 20);

        return [
            'tanggal' => fake()->dateTimeBetween('-1 month', 'now'),
            'jenis_mutasi' => $jenis,
            'jumlah' => $jumlah,
            'keterangan' => $jenis === 'in' ? 'Penambahan stok' : 'Pengurangan stok',
            'user_id' => User::inRandomOrder()->first()->id ?? User::factory(),
            'product_location_id' => ProductLocation::inRandomOrder()->first()->id ?? ProductLocation::factory(),
        ];
    }
}
