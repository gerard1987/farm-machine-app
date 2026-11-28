<?php

namespace App\View\Components;

use App\Models\ProductBox;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class FarmMachine extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  Collection<int, ProductBox>  $boxes  Product boxes with their product loaded.
     * @param  string|null  $instructions  Short explanation shown above the boxes on how to use the farm machine.
     * @param  array<string, string>  $boxConfig  Configuration passed on to every product box.
     * @param  string|null  $paymentPanelUrl  URL that renders the payment panel for a box; enables updating the panel asynchronously.
     */
    public function __construct(
        public Collection $boxes = new Collection,
        public int $boxesPerRow = 4,
        public ?int $selectedProductBoxId = null,
        public ?string $instructions = 'Kies een vak met het product dat je wilt, of selecteer het in het bedieningspaneel. Betaal en neem het product daarna uit het vak; het komt dan in je winkelmandje.',
        public array $boxConfig = [],
        public ?string $paymentPanelUrl = null,
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.farm-machine');
    }
}
