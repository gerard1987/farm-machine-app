<?php

namespace App\View\Components\FarmMachine;

use App\Enums\PaymentStatus;
use App\Models\ProductBox;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class PaymentPanel extends Component
{
    /**
     * @var array{title: string, currency: string, payAction: string, takeOutAction: string, payLabel: string, takeOutLabel: string}
     */
    public array $settings;

    /**
     * Create a new component instance.
     *
     * @param  array<string, string>  $config
     * @param  Collection<int, ProductBox>  $boxes  Product boxes of the farm machine with their product loaded.
     */
    public function __construct(
        array $config = [],
        public Collection $boxes = new Collection,
        public ?ProductBox $selectedBox = null,
        public PaymentStatus $paymentStatus = PaymentStatus::Open,
    ) {
        $this->settings = array_merge([
            'title' => 'Bedieningspaneel',
            'currency' => '€',
            'payAction' => route('farm-machine.pay'),
            'takeOutAction' => route('farm-machine.take-out'),
            'payLabel' => 'Betalen',
            'takeOutLabel' => 'Product uitnemen',
        ], $config);
    }

    /**
     * Get the boxes that contain a product, ordered by their position in the machine.
     *
     * @return Collection<int, ProductBox>
     */
    public function filledBoxes(): Collection
    {
        return $this->boxes
            ->filter(fn (ProductBox $box): bool => $box->product !== null)
            ->sortBy('order')
            ->values();
    }

    /**
     * Get the text of a box option in the selection dropdown.
     */
    public function boxOptionLabel(ProductBox $box): string
    {
        return 'Vak '.$box->order.' - '.$box->product->name.' - '.$box->product->formattedPrice($this->settings['currency']);
    }

    /**
     * Determine if the selected box contains a product that can be bought.
     */
    public function hasSelectedProduct(): bool
    {
        return $this->selectedBox?->product !== null;
    }

    /**
     * Determine if the pay button can be used.
     *
     * Any filled box can be chosen in the dropdown and paid for, unless the selected box is already paid.
     * The server checks the payment status of the box that is actually posted.
     */
    public function canPay(): bool
    {
        return $this->filledBoxes()->isNotEmpty() && $this->paymentStatus === PaymentStatus::Open;
    }

    /**
     * Determine if the paid product can be taken out of the box.
     */
    public function canTakeOut(): bool
    {
        return $this->hasSelectedProduct() && $this->paymentStatus === PaymentStatus::Received;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.farm-machine.payment-panel');
    }
}
