<?php

namespace App\View\Components;

use App\Models\ProductBox;
use App\Models\Stock;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class InventoryProduct extends Component
{
    /**
     * Column template shared by the static inventory header and every stock row on wider screens.
     */
    public const ROW_COLUMNS = 'md:grid-cols-[3rem_minmax(6rem,1fr)_minmax(4rem,6rem)_5.5rem_5.5rem_minmax(6rem,8rem)]';

    /**
     * Create a new component instance.
     *
     * @param  Stock  $stock  Stock item with its product and product type loaded.
     * @param  Collection<int, ProductBox>  $productBoxes  Empty farm machine boxes meant for the product type of the stock item.
     * @param  string|null  $fillBoxUrl  Url to post the chosen box to; without it no box can be chosen.
     */
    public function __construct(
        public Stock $stock,
        public Collection $productBoxes = new Collection,
        public ?string $fillBoxUrl = null,
    ) {}

    /**
     * Determine if the stock item can be put in a farm machine box from this row.
     */
    public function canChooseProductBox(): bool
    {
        return $this->fillBoxUrl !== null;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.inventory-product');
    }
}
