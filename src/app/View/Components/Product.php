<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Product extends Component
{
    /**
     * @var array{currency: string}
     */
    public array $settings;

    /**
     * Create a new component instance.
     *
     * @param  array{name: string, price: float, unit: string}  $product
     * @param  array<string, string>  $config
     */
    public function __construct(
        public array $product,
        public ?string $href = null,
        array $config = [],
    ) {
        $this->settings = array_merge([
            'currency' => '€',
        ], $config);
    }

    /**
     * Get the product price formatted with the configured currency.
     */
    public function formattedPrice(): string
    {
        return $this->settings['currency'].' '.number_format($this->product['price'], 2, ',', '.');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.product');
    }
}
