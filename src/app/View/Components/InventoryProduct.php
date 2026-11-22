<?php

namespace App\View\Components;

use App\Models\Stock;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InventoryProduct extends Component
{
    /**
     * Column template shared by the static inventory header and every stock row on wider screens.
     */
    public const ROW_COLUMNS = 'md:grid-cols-[3rem_minmax(6rem,1fr)_minmax(4rem,6rem)_5.5rem_5.5rem]';

    /**
     * Create a new component instance.
     *
     * @param  Stock  $stock  Stock item with its product and product type loaded.
     */
    public function __construct(
        public Stock $stock,
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.inventory-product');
    }
}
