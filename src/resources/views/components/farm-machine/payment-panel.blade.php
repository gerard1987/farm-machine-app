@php
    $isGetForm = strtoupper($settings['method']) === 'GET';
    $buttonClasses = 'rounded-md border px-4 py-2 text-sm font-medium transition disabled:cursor-not-allowed disabled:border-accent disabled:bg-background-light disabled:text-text/40';
@endphp

<form
    method="{{ $isGetForm ? 'GET' : 'POST' }}"
    @if ($settings['action']) action="{{ $settings['action'] }}" @endif
    {{ $attributes->class('flex h-full flex-col gap-4 rounded-md border border-accent bg-background-light p-6') }}
>
    @unless ($isGetForm)
        @csrf
        @method($settings['method'])
    @endunless

    <h2 class="text-2xl text-foreground-dark">{{ $settings['title'] }}</h2>

    <input type="hidden" name="vak" value="{{ $selectedBox['number'] ?? '' }}">

    <div class="flex flex-col gap-1">
        <span class="text-xs">Geselecteerd product vak nummer {{ $selectedBox['number'] ?? '' }}</span>
        <output class="rounded-md border border-text px-3 py-2 text-center text-xs">
            {{ $selectedProductDescription() }}
        </output>
    </div>

    <div class="flex flex-col gap-1">
        <span class="text-xs">Betaal status</span>
        <output class="rounded-md border border-text px-3 py-2 text-center text-xs">
            {{ $paymentStatus->label() }}
        </output>
    </div>

    <button
        type="submit"
        name="actie"
        value="betalen"
        class="{{ $buttonClasses }} border-foreground-dark bg-foreground-dark text-background-light hover:bg-foreground-dark/90"
        @disabled(! $canPay())
    >
        {{ $settings['payLabel'] }}
    </button>

    <div class="grid grid-cols-2 gap-2">
        <button
            type="submit"
            name="actie"
            value="openen"
            class="{{ $buttonClasses }} border-text hover:border-foreground-dark hover:text-foreground-dark"
            @disabled(! $canOpenBox())
        >
            {{ $settings['openLabel'] }}
        </button>
        <button
            type="submit"
            name="actie"
            value="sluiten"
            class="{{ $buttonClasses }} border-text hover:border-foreground-dark hover:text-foreground-dark"
            disabled
        >
            {{ $settings['closeLabel'] }}
        </button>
    </div>
</form>
