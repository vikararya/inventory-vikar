<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Location;

class ProductLocationFactory extends Factory
{
    protected $table = 'product_location';

    public function definition(): array
    {
        return [
            'product_id' => Product::inRandomOrder()->first()->id ?? Product::factory(),
            'location_id' => Location::inRandomOrder()->first()->id ?? Location::factory(),
            'stok' => fake()->numberBetween(10, 100),
        ];
    }
}
