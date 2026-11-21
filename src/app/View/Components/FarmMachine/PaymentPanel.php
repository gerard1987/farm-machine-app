<?php

namespace App\View\Components\FarmMachine;

use App\Enums\PaymentStatus;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PaymentPanel extends Component
{
    /**
     * @var array{title: string, action: string|null, method: string, currency: string, payLabel: string, openLabel: string, closeLabel: string}
     */
    public array $settings;

    /**
     * Create a new component instance.
     *
     * @param  array<string, string|null>  $config
     * @param  array{number: int, product: array{name: string, price: float}|null}|null  $selectedBox
     */
    public function __construct(
        array $config = [],
        public ?array $selectedBox = null,
        public PaymentStatus $paymentStatus = PaymentStatus::Open,
    ) {
        $this->settings = array_merge([
            'title' => 'Bedieningspaneel',
            'action' => null,
            'method' => 'GET',
            'currency' => '€',
            'payLabel' => 'Betalen',
            'openLabel' => 'Vak openen',
            'closeLabel' => 'Vak sluiten',
        ], $config);
    }

    /**
     * Determine if the selected box contains a product that can be bought.
     */
    public function hasSelectedProduct(): bool
    {
        return $this->selectedBox !== null && $this->selectedBox['product'] !== null;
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
            return 'Vak '.$this->selectedBox['number'].' is leeg';
        }

        $product = $this->selectedBox['product'];

        return $product['name'].' - '.$this->settings['currency'].' '.number_format($product['price'], 2, ',', '.');
    }

    /**
     * Determine if the pay button can be used.
     */
    public function canPay(): bool
    {
        return $this->hasSelectedProduct() && $this->paymentStatus === PaymentStatus::Open;
    }

    /**
     * Determine if the open box button can be used.
     */
    public function canOpenBox(): bool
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
