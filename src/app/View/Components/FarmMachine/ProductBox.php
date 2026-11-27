<?php

namespace App\View\Components\FarmMachine;

use App\Models\Product;
use App\Models\ProductType;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class ProductBox extends Component
{
    public const SELECTED_CLASSES = 'border-foreground-dark ring-2 ring-foreground-dark';

    public const FILLED_UNSELECTED_CLASSES = 'border-text';

    /**
     * @var array{currency: string, boxLabel: string, emptyLabel: string}
     */
    public array $settings;

    /**
     * Create a new component instance.
     *
     * @param  Collection<int, ProductType>  $productTypes  When given, a dropdown to choose the box's product type is shown.
     * @param  string|null  $productTypeUrl  URL the product type dropdown is submitted to.
     * @param  string|null  $emptyBoxUrl  When given, a filled box shows a button that takes its product out.
     * @param  array<string, string>  $config
     */
    public function __construct(
        public int $number,
        public ?int $productBoxId = null,
        public ?Product $product = null,
        public bool $isSelected = false,
        public ?string $href = null,
        public ?int $productTypeId = null,
        public Collection $productTypes = new Collection,
        public ?string $productTypeUrl = null,
        public ?string $emptyBoxUrl = null,
        array $config = [],
    ) {
        $this->settings = array_merge([
            'currency' => '€',
            'boxLabel' => 'Vak',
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
        return $this->product?->formattedPrice($this->settings['currency']);
    }

    /**
     * Determine if the button that takes the product out of the box is shown.
     */
    public function canBeEmptied(): bool
    {
        return $this->emptyBoxUrl !== null && $this->isFilled();
    }

    /**
     * Determine if the product type dropdown is shown.
     */
    public function hasProductTypeChoice(): bool
    {
        return $this->productTypes->isNotEmpty() && $this->productTypeUrl !== null;
    }

    /**
     * Determine if the product type can be changed, which is only possible for an empty box.
     */
    public function canChangeProductType(): bool
    {
        return $this->hasProductTypeChoice() && ! $this->isFilled();
    }

    /**
     * Get the classes that mark the box as selected.
     */
    public function selectedClasses(): string
    {
        return self::SELECTED_CLASSES;
    }

    /**
     * Get the classes the box has when it is not selected.
     */
    public function unselectedClasses(): string
    {
        return $this->isFilled() ? self::FILLED_UNSELECTED_CLASSES : '';
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.farm-machine.product-box');
    }
}
