<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    /**
     * Show the contact page with the location of the farm.
     */
    public function __invoke(): View
    {
        return view('contact', [
            'location' => $this->location(),
        ]);
    }

    /**
     * Get the location of the farm shown on the map.
     *
     * @return array{name: string, street: string, city: string, latitude: float, longitude: float, zoom: int}
     */
    private function location(): array
    {
        return [
            'name' => 'Boerderij Joep',
            'street' => 'Boerderijweg 1',
            'city' => '3811 AA Amersfoort',
            'latitude' => 52.1561,
            'longitude' => 5.3878,
            'zoom' => 15,
        ];
    }
}
