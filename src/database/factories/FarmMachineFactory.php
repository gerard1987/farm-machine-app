<?php

namespace Database\Factories;

use App\Models\FarmMachine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FarmMachine>
 */
class FarmMachineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Boerderijautomaat '.fake()->unique()->numberBetween(1, 1000),
        ];
    }
}
