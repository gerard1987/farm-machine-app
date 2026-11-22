<?php

namespace Database\Seeders;

use App\Models\ProductType;
use Illuminate\Database\Seeder;

class ProductTypeSeeder extends Seeder
{
    /**
     * The product types with the unit their products are measured in.
     *
     * @var array<string, string>
     */
    private const PRODUCT_TYPES = [
        'Vlees' => 'g',
        'Zuivel' => 'L',
        'Kaas' => 'kg',
        'Eieren' => 'stuks',
    ];

    /**
     * Seed the product types.
     *
     * Existing product types are updated by name, so the seeder can be run more than once.
     */
    public function run(): void
    {
        foreach (self::PRODUCT_TYPES as $name => $unit) {
            ProductType::updateOrCreate(['name' => $name], ['unit' => $unit]);
        }
    }
}
