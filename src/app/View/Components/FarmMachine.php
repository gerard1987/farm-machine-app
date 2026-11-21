<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FarmMachine extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  array<int, array{number: int, product: array{name: string, price: float}|null}>  $boxes
     * @param  array<string, string>  $boxConfig  Configuration passed on to every product box.
     */
    public function __construct(
        public array $boxes = [],
        public int $boxesPerRow = 4,
        public ?int $selectedBoxNumber = null,
        public string $title = 'Product vakken',
        public array $boxConfig = [],
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.farm-machine');
    }
}
