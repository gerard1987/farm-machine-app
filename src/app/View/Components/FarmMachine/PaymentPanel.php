<?php

namespace App\View\Components\FarmMachine;

use App\Enums\PaymentStatus;
use App\Models\ProductBox;
use Closure;
use Illuminate\Contracts\View\View;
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
     */
    public function __construct(
        array $config = [],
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
     * Determine if the selected box contains a product that can be bought.
     */
    public function hasSelectedProduct(): bool
    {
        return $this->selectedBox?->product !== null;
    }

    /**
     * Get the description of the selected box shown in the panel.
     */
    public function selectedProductDescription(): string
    {
        if ($this->selectedBox === null) {
            return 'Geen vak geselecteerd';
        }

        if (! $this->hasSelectedProduct()) {
            return 'Vak '.$this->selectedBox->order.' is leeg';
        }

        $product = $this->selectedBox->product;

        return $product->name.' - '.$product->formattedPrice($this->settings['currency']);
    }

    /**
     * Determine if the pay button can be used.
     */
    public function canPay(): bool
    {
        return $this->hasSelectedProduct() && $this->paymentStatus === PaymentStatus::Open;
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
