<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_type_id' => ProductType::factory(),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'image_url' => null,
            'amount' => fake()->randomFloat(2, 0.5, 10),
            'price' => fake()->randomFloat(2, 0.5, 25),
        ];
    }
}
