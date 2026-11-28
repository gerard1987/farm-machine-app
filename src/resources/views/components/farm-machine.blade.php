<div
    {{ $attributes->class('grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]') }}
    data-farm-machine
    @if ($paymentPanelUrl) data-payment-panel-url="{{ $paymentPanelUrl }}" @endif
>
    <x-farm-machine.product-boxes
        :boxes="$boxes"
        :boxes-per-row="$boxesPerRow"
        :selected-product-box-id="$selectedProductBoxId"
        :instructions="$instructions"
        :box-config="$boxConfig"
    />

    <div class="flex flex-col gap-6">
        @isset($paymentPanel)
            <aside data-payment-panel class="group/payment-panel relative">
                <div data-payment-panel-content aria-live="polite" class="h-full transition-opacity group-aria-busy/payment-panel:opacity-40">
                    {{ $paymentPanel }}
                </div>

                <div role="status" class="absolute inset-0 hidden items-center justify-center group-aria-busy/payment-panel:flex">
                    <svg class="size-10 animate-spin text-foreground-dark" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25" />
                        <path d="M22 12a10 10 0 0 0-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                    </svg>
                    <span class="sr-only">Bedieningspaneel wordt geladen</span>
                </div>
            </aside>
        @endisset

        @isset($shoppingCart)
            <div data-shopping-cart aria-live="polite">
                {{ $shoppingCart }}
            </div>
        @endisset
    </div>
</div>
