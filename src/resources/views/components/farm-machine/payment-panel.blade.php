@php
    $buttonClasses = 'rounded-md border px-4 py-2 text-sm font-medium transition disabled:cursor-not-allowed disabled:border-accent disabled:bg-background-light disabled:text-text/40';
    $filledBoxes = $filledBoxes();
@endphp

<form
    method="POST"
    action="{{ $settings['payAction'] }}"
    {{ $attributes->class('flex h-full flex-col gap-4 rounded-md border border-accent bg-background-light p-6') }}
>
    @csrf

    <h2 class="text-2xl text-foreground-dark">{{ $settings['title'] }}</h2>

    <div class="flex flex-col gap-1">
        <label for="payment-panel-product-box" class="text-xs">Kies een product vak</label>
        <select
            id="payment-panel-product-box"
            name="product_box_id"
            class="rounded-md border border-text bg-background-light px-3 py-2 text-xs"
            @disabled($filledBoxes->isEmpty())
            required
        >
            <option value="" disabled @selected(! $filledBoxes->contains('id', $selectedBox?->id))>
                {{ $filledBoxes->isEmpty() ? 'Geen gevulde vakken' : 'Kies een vak' }}
            </option>

            @foreach ($filledBoxes as $box)
                <option value="{{ $box->id }}" @selected($box->id === $selectedBox?->id)>
                    {{ $boxOptionLabel($box) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1">
        <span class="text-xs">Betaal status</span>
        <output class="rounded-md border border-text px-3 py-2 text-center text-xs">
            {{ $paymentStatus->label() }}
        </output>
    </div>

    @error('product_box_id')
        <p class="rounded-md bg-red-50 px-3 py-2 text-xs text-red-700" role="alert">{{ $message }}</p>
    @enderror

    <button
        type="submit"
        formaction="{{ $settings['payAction'] }}"
        class="{{ $buttonClasses }} border-foreground-dark bg-foreground-dark text-background-light hover:bg-foreground-dark/90"
        @disabled(! $canPay())
    >
        {{ $settings['payLabel'] }}
    </button>

    @if ($canTakeOut())
        <button
            type="submit"
            formaction="{{ $settings['takeOutAction'] }}"
            class="{{ $buttonClasses }} border-foreground-dark text-foreground-dark hover:bg-foreground-dark hover:text-background-light"
        >
            {{ $settings['takeOutLabel'] }}
        </button>
    @endif
</form>
