<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LocationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_lokasi' => strtoupper(fake()->bothify('LOC-###')),
            'nama_lokasi' => fake()->city(),
            'keterangan' => fake()->sentence(),
        ];
    }
}
