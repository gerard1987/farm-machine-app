<?php

namespace App\View\Components\FarmMachine;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class ShoppingCart extends Component
{
    /**
     * @var array{title: string, emptyLabel: string}
     */
    public array $settings;

    /**
     * Create a new component instance.
     *
     * @param  Collection<int, Product>  $products  Products with their product type loaded.
     * @param  array<string, string>  $config
     */
    public function __construct(
        public Collection $products = new Collection,
        array $config = [],
    ) {
        $this->settings = array_merge([
            'title' => 'Winkelwagen',
            'emptyLabel' => 'Je winkelwagen is leeg.',
        ], $config);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.farm-machine.shopping-cart');
    }
}
