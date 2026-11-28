<?php

namespace App\View\Components\FarmMachine;

use App\Models\ProductBox;
use App\Models\ProductType;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class ProductBoxes extends Component
{
    public const MAX_BOXES_PER_ROW = 6;

    /**
     * Create a new component instance.
     *
     * @param  Collection<int, ProductBox>  $boxes  Product boxes with their product loaded.
     * @param  string|null  $instructions  Short explanation shown above the boxes on how to use them.
     * @param  array<string, string>  $boxConfig  Configuration passed on to every product box.
     * @param  Collection<int, ProductType>  $productTypes  When given, every box shows a dropdown to choose its product type.
     * @param  string|null  $productTypeUrl  URL the product type dropdowns are submitted to.
     * @param  string|null  $emptyBoxUrl  When given, filled boxes show a button that takes their product out.
     */
    public function __construct(
        public Collection $boxes = new Collection,
        public int $boxesPerRow = 4,
        public ?int $selectedProductBoxId = null,
        public ?string $instructions = null,
        public array $boxConfig = [],
        public bool $isSelectable = true,
        public Collection $productTypes = new Collection,
        public ?string $productTypeUrl = null,
        public ?string $emptyBoxUrl = null,
    ) {}

    /**
     * Determine the number of columns on the largest screen size.
     *
     * The configured boxes per row is capped by the amount of boxes, so a
     * machine with fewer boxes than the configured row size never shows empty columns.
     */
    public function columnCount(): int
    {
        return max(1, min($this->boxesPerRow, count($this->boxes), self::MAX_BOXES_PER_ROW));
    }

    /**
     * Get the responsive grid classes for the product boxes.
     *
     * Classes are written out in full so Tailwind can detect them.
     */
    public function gridClasses(): string
    {
        return match ($this->columnCount()) {
            1 => 'grid-cols-1',
            2 => 'grid-cols-1 sm:grid-cols-2',
            3 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
            4 => 'grid-cols-2 lg:grid-cols-4',
            5 => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-5',
            default => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6',
        };
    }

    /**
     * Get the URL that selects the given box on the current page, or null when boxes are not selectable.
     */
    public function selectUrl(int $productBoxId): ?string
    {
        if (! $this->isSelectable) {
            return null;
        }

        return request()->fullUrlWithQuery(['product_box_id' => $productBoxId]);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.farm-machine.product-boxes');
    }
}
