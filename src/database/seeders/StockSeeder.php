<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    /**
     * The number of items in stock per product name.
     *
     * @var array<string, int>
     */
    private const STOCK_PER_PRODUCT = [
        'Entrecote' => 4,
        'Ribeye' => 3,
        'Ossenhaas' => 1,
        'Rosbief' => 2,
        'Biefstuk' => 1,
        'Kogelbiefstuk' => 5,
        'Hamburgers' => 1,
        'Worstjes' => 11,
        'Tartaar' => 1,
        'Gehakt' => 7,
        'Magere lappen' => 1,
        'Sucadelappen' => 1,
        'Riblappen' => 2,
        'Melk' => 10,
        'Eieren' => 12,
        'Kaas' => 4,
    ];

    /**
     * Seed the stock in storage of the products created by the ProductSeeder.
     *
     * The stock in storage of each product is topped up or trimmed to the listed amount,
     * so the seeder can be run more than once. Sold items and items in a farm machine box are left alone.
     */
    public function run(): void
    {
        foreach (self::STOCK_PER_PRODUCT as $productName => $stockCount) {
            $product = Product::where('name', $productName)->firstOrFail();
            $missingStockCount = $stockCount - $product->stocks()->inStorage()->count();

            if ($missingStockCount > 0) {
                $product->stocks()->createMany(array_fill(0, $missingStockCount, []));
            }

            if ($missingStockCount < 0) {
                $product->stocks()->inStorage()->latest('id')->limit(-$missingStockCount)->delete();
            }
        }
    }
}
