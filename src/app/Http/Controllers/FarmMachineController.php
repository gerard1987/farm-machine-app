<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FarmMachineController extends Controller
{
    /**
     * Show the farm machine with its product boxes.
     */
    public function __invoke(Request $request): View
    {
        $boxes = $this->boxes();

        return view('farm-machine', [
            'boxes' => $boxes,
            'selectedBox' => collect($boxes)->firstWhere('number', $request->integer('vak')),
        ]);
    }

    /**
     * Get the placeholder boxes of the farm machine until products are stored in the database.
     *
     * @return array<int, array{number: int, product: array{name: string, price: float}|null}>
     */
    private function boxes(): array
    {
        return [
            ['number' => 1, 'product' => ['name' => 'Eieren (6 stuks)', 'price' => 2.50]],
            ['number' => 2, 'product' => null],
            ['number' => 3, 'product' => null],
            ['number' => 4, 'product' => ['name' => 'Boerenkaas', 'price' => 7.95]],
            ['number' => 5, 'product' => null],
            ['number' => 6, 'product' => ['name' => 'Aardappelen (2 kg)', 'price' => 3.00]],
            ['number' => 7, 'product' => ['name' => 'Verse melk (1 L)', 'price' => 1.75]],
            ['number' => 8, 'product' => null],
        ];
    }
}
