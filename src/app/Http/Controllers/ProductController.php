<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    /**
     * Show an overview of all products.
     */
    public function __invoke(): View
    {
        return view('products', [
            'products' => $this->products(),
        ]);
    }

    /**
     * Get the placeholder products until products are stored in the database.
     *
     * @return array<int, array{name: string, price: float, unit: string}>
     */
    private function products(): array
    {
        return [
            ['name' => 'Eieren', 'price' => 2.50, 'unit' => '6 stuks'],
            ['name' => 'Boerenkaas', 'price' => 7.95, 'unit' => '500 g'],
            ['name' => 'Aardappelen', 'price' => 3.00, 'unit' => '2 kg'],
            ['name' => 'Verse melk', 'price' => 1.75, 'unit' => '1 L'],
            ['name' => 'Boerenyoghurt', 'price' => 2.25, 'unit' => '1 L'],
            ['name' => 'Roomboter', 'price' => 3.49, 'unit' => '250 g'],
            ['name' => 'Appels', 'price' => 2.99, 'unit' => '1 kg'],
            ['name' => 'Peren', 'price' => 3.29, 'unit' => '1 kg'],
            ['name' => 'Wortelen', 'price' => 1.50, 'unit' => '1 kg'],
            ['name' => 'Uien', 'price' => 1.25, 'unit' => '1 kg'],
            ['name' => 'Honing', 'price' => 5.95, 'unit' => '350 g'],
            ['name' => 'Aardbeienjam', 'price' => 4.50, 'unit' => '300 g'],
        ];
    }
}
