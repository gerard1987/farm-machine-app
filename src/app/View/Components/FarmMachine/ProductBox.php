<?php

namespace App\View\Components\FarmMachine;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProductBox extends Component
{
    /**
     * @var array{currency: string, boxLabel: string, filledLabel: string, emptyLabel: string}
     */
    public array $settings;

    /**
     * Create a new component instance.
     *
     * @param  array{name: string, price: float}|null  $product
     * @param  array<string, string>  $config
     */
    public function __construct(
        public int $number,
        public ?array $product = null,
        public bool $isSelected = false,
        public ?string $href = null,
        array $config = [],
    ) {
        $this->settings = array_merge([
            'currency' => '€',
            'boxLabel' => 'Vak',
            'filledLabel' => 'Gevuld',
            'emptyLabel' => 'Leeg',
        ], $config);
    }

    /**
     * Determine if the box contains a product.
     */
    public function isFilled(): bool
    {
        return $this->product !== null;
    }

    /**
     * Get the product price formatted with the configured currency.
     */
    public function formattedPrice(): ?string
    {
        if (! $this->isFilled()) {
            return null;
        }

        return $this->settings['currency'].' '.number_format($this->product['price'], 2, ',', '.');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.farm-machine.product-box');
    }
}
