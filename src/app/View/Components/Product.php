<?php

namespace App\View\Components;

use App\Models\Product as ProductModel;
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
     * @param  array<string, string>  $config
     */
    public function __construct(
        public ProductModel $product,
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
        return $this->product->formattedPrice($this->settings['currency']);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.product');
    }
}
