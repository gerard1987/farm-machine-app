<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\View\Component;

class InventoryProduct extends Component
{
    /**
     * Column template shared by the static inventory header and every product row on wide screens.
     */
    public const ROW_COLUMNS = 'xl:grid-cols-[4rem_minmax(8rem,1fr)_5.5rem_7rem_4.5rem_5.5rem_5.5rem_auto]';

    /**
     * Create a new component instance.
     *
     * @param  array{id: int, name: string, price: float, type: string, box_number: int|null, created_at: string, updated_at: string}  $product
     * @param  array<int, string>  $productTypes
     * @param  array<int, int>  $boxNumbers
     */
    public function __construct(
        public array $product,
        public array $productTypes = [],
        public array $boxNumbers = [],
    ) {}

    /**
     * Get the price as a value for a number input.
     */
    public function priceValue(): string
    {
        return number_format($this->product['price'], 2, '.', '');
    }

    /**
     * Format a stored date for display in the inventory.
     */
    public function formattedDate(string $date): string
    {
        return Carbon::parse($date)->format('d-m-Y');
    }

    /**
     * Get the name of a form field for this product.
     */
    public function fieldName(string $field): string
    {
        return 'products['.$this->product['id'].']['.$field.']';
    }

    /**
     * Get the unique id of a form field for this product.
     */
    public function fieldId(string $field): string
    {
        return 'product-'.$this->product['id'].'-'.$field;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.inventory-product');
    }
}
