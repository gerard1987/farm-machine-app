@php
    $isLink = $isFilled() && $href !== null;
    $tag = $isLink ? 'a' : 'div';
@endphp

<x-tooltip data-product-box-wrapper :text="$product?->description">
    <{{ $tag }}
        @if ($isLink) href="{{ $href }}" @endif
        data-product-box
        data-product-box-id="{{ $productBoxId }}"
        data-is-filled="{{ $isFilled() ? 'true' : 'false' }}"
        data-product-type-id="{{ $productTypeId }}"
        data-selected-classes="{{ $selectedClasses() }}"
        data-unselected-classes="{{ $unselectedClasses() }}"
        {{ $attributes->class([
            'relative flex h-full min-h-40 flex-col items-center justify-center gap-1 rounded-md border p-3 text-center text-sm',
            'group-aria-busy/inventory:not-data-loading:opacity-50 group-aria-busy/inventory:not-data-loading:grayscale',
            'bg-background-light' => $isFilled(),
            'transition hover:border-foreground-dark aria-disabled:pointer-events-none aria-disabled:opacity-50' => $isLink,
            $selectedClasses() => $isSelected,
            $unselectedClasses() => ! $isSelected,
            'border-dashed border-text/40 bg-accent/20 text-text/50' => ! $isFilled(),
        ]) }}
        @if ($isSelected) aria-current="true" @endif
        @unless ($isFilled()) aria-disabled="true" @endunless
    >
        @if ($isFilled())
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="" class="size-14 rounded-md object-cover sm:size-16" loading="lazy">
            @endif
            <span class="text-xs text-text/60">{{ $settings['boxLabel'] }} {{ $number }}</span>
            <span class="font-semibold">{{ $product->name }}</span>
            <span class="font-bold text-foreground-dark">{{ $formattedPrice() }}</span>
        @else
            <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5 12 3l8.25 4.5v9L12 21l-8.25-4.5v-9Z" stroke-dasharray="2 2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5 12 12l8.25-4.5M12 12v9" />
            </svg>
            <span class="text-xs">{{ $settings['boxLabel'] }} {{ $number }}</span>
            <span class="font-bold">{{ $settings['emptyLabel'] }}</span>
        @endif

        @if ($canBeEmptied())
            <form method="POST" action="{{ $emptyBoxUrl }}" data-empty-box-form class="mt-1 w-full">
                @csrf
                <input type="hidden" name="product_box_id" value="{{ $productBoxId }}">
                <input type="hidden" name="page" value="{{ request()->integer('page', 1) }}">
                <button type="submit" class="w-full rounded-md border border-text px-2 py-1 text-xs hover:border-red-700 hover:text-red-700">
                    Uit vak halen
                </button>
            </form>
        @endif

        @if ($hasProductTypeChoice())
            <form method="POST" action="{{ $productTypeUrl }}" data-product-type-form class="mt-2 flex w-full flex-col gap-1 text-text">
                @csrf
                <input type="hidden" name="product_box_id" value="{{ $productBoxId }}">
                <label for="product-box-{{ $number }}-product-type" class="sr-only">Producttype voor {{ $settings['boxLabel'] }} {{ $number }}</label>
                <select
                    id="product-box-{{ $number }}-product-type"
                    name="product_type_id"
                    data-product-type-select
                    class="w-full rounded-md border border-accent bg-background-light px-2 py-1 text-xs focus:border-foreground-dark focus:outline-none disabled:opacity-60"
                    @disabled(! $canChangeProductType())
                >
                    <option value="">Geen producttype</option>
                    @foreach ($productTypes as $productType)
                        <option value="{{ $productType->id }}" @selected($productType->id === $productTypeId)>{{ $productType->name }}</option>
                    @endforeach
                </select>
                @if ($canChangeProductType())
                    <noscript>
                        <button type="submit" class="w-full rounded-md border border-foreground-dark px-2 py-1 text-xs text-foreground-dark">Opslaan</button>
                    </noscript>
                @endif
            </form>
        @endif
    </{{ $tag }}>
</x-tooltip>
