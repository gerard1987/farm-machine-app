<?php

namespace Database\Factories;

use App\Models\FarmMachine;
use App\Models\Product;
use App\Models\ProductBox;
use App\Models\ProductType;
use App\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductBox>
 */
class ProductBoxFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'farm_machine_id' => FarmMachine::factory(),
            'product_type_id' => ProductType::factory(),
            'order' => fake()->unique()->numberBetween(1, 100),
        ];
    }

    /**
     * Indicate that the box has no product type and no stock item assigned.
     */
    public function empty(): static
    {
        return $this->state(fn (array $attributes) => [
            'product_type_id' => null,
            'stock_id' => null,
        ]);
    }

    /**
     * Indicate that the box is filled with a stock item of a product of the box's product type.
     */
    public function filled(): static
    {
        return $this->state([
            'stock_id' => fn (array $attributes) => Stock::factory()
                ->for(Product::factory()->state(['product_type_id' => $attributes['product_type_id']]))
                ->create()
                ->id,
        ]);
    }
}
