<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;

class InventoryController extends Controller
{
    private const BOX_COUNT = 8;

    /**
     * @var array<int, string>
     */
    private const PRODUCT_TYPES = ['Zuivel', 'Groente', 'Fruit', 'Vlees', 'Overig'];

    /**
     * Show the inventory with all products and the current filling of the farm machine.
     */
    public function __invoke(): View
    {
        $products = $this->products();

        return view('inventory', [
            'products' => $products,
            'productTypes' => self::PRODUCT_TYPES,
            'boxNumbers' => range(1, self::BOX_COUNT),
            'boxes' => $this->boxes($products),
        ]);
    }

    /**
     * Get the placeholder products until products are stored in the database.
     *
     * @return array<int, array{id: int, name: string, price: float, type: string, box_number: int|null, created_at: string, updated_at: string}>
     */
    private function products(): array
    {
        return [
            ['id' => 1, 'name' => 'Eieren (6 stuks)', 'price' => 2.50, 'type' => 'Overig', 'box_number' => 1, 'created_at' => '2026-01-01', 'updated_at' => '2026-01-01'],
            ['id' => 2, 'name' => 'Boerenkaas', 'price' => 7.95, 'type' => 'Zuivel', 'box_number' => 4, 'created_at' => '2026-01-01', 'updated_at' => '2026-02-14'],
            ['id' => 3, 'name' => 'Aardappelen (2 kg)', 'price' => 3.00, 'type' => 'Groente', 'box_number' => 6, 'created_at' => '2026-01-03', 'updated_at' => '2026-01-03'],
            ['id' => 4, 'name' => 'Verse melk (1 L)', 'price' => 1.75, 'type' => 'Zuivel', 'box_number' => 7, 'created_at' => '2026-01-05', 'updated_at' => '2026-03-01'],
            ['id' => 5, 'name' => 'Boerenyoghurt', 'price' => 2.25, 'type' => 'Zuivel', 'box_number' => null, 'created_at' => '2026-01-10', 'updated_at' => '2026-01-10'],
            ['id' => 6, 'name' => 'Appels (1 kg)', 'price' => 2.99, 'type' => 'Fruit', 'box_number' => null, 'created_at' => '2026-02-01', 'updated_at' => '2026-02-01'],
            ['id' => 7, 'name' => 'Wortelen (1 kg)', 'price' => 1.50, 'type' => 'Groente', 'box_number' => null, 'created_at' => '2026-02-01', 'updated_at' => '2026-02-20'],
            ['id' => 8, 'name' => 'Rundergehakt (500 g)', 'price' => 6.50, 'type' => 'Vlees', 'box_number' => null, 'created_at' => '2026-02-15', 'updated_at' => '2026-02-15'],
            ['id' => 9, 'name' => 'Honing (350 g)', 'price' => 5.95, 'type' => 'Overig', 'box_number' => null, 'created_at' => '2026-03-01', 'updated_at' => '2026-03-01'],
        ];
    }

    /**
     * Build the farm machine boxes from the box each product is assigned to.
     *
     * @param  array<int, array{id: int, name: string, price: float, type: string, box_number: int|null, created_at: string, updated_at: string}>  $products
     * @return array<int, array{number: int, product: array{name: string, price: float}|null}>
     */
    private function boxes(array $products): array
    {
        $productsByBoxNumber = collect($products)->whereNotNull('box_number')->keyBy('box_number');

        return array_map(fn (int $boxNumber) => [
            'number' => $boxNumber,
            'product' => $productsByBoxNumber->has($boxNumber)
                ? Arr::only($productsByBoxNumber[$boxNumber], ['name', 'price'])
                : null,
        ], range(1, self::BOX_COUNT));
    }
}
