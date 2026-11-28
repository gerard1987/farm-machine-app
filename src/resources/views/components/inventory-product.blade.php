@php
    $labelClasses = 'text-xs font-semibold md:sr-only';
@endphp

<article
    draggable="true"
    data-stock-item
    data-stock-id="{{ $stock->id }}"
    data-product-type-id="{{ $stock->product->product_type_id }}"
    {{ $attributes->class([
        'relative grid cursor-grab grid-cols-2 gap-3 rounded-md border border-accent p-4 transition hover:bg-background-dark active:cursor-grabbing sm:grid-cols-3',
        'md:items-center md:gap-2 md:rounded-none md:border-0 md:border-b md:px-2 md:py-2',
        'group-aria-busy/inventory:not-data-loading:opacity-50 group-aria-busy/inventory:not-data-loading:grayscale',
        \App\View\Components\InventoryProduct::ROW_COLUMNS,
    ]) }}
>
    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Id</span>
        <span class="text-xs">{{ $stock->id }}</span>
    </div>

    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Naam</span>
        <span class="text-sm font-medium">{{ $stock->product->name }}</span>
    </div>

    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Type</span>
        <span class="text-xs">{{ $stock->product->productType->name }}</span>
    </div>

    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Aangemaakt</span>
        <span class="text-xs">{{ $stock->created_at->format('d-m-Y') }}</span>
    </div>

    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Aangepast</span>
        <span class="text-xs">{{ $stock->updated_at->format('d-m-Y') }}</span>
    </div>

    @if ($canChooseProductBox())
        <form method="POST" action="{{ $fillBoxUrl }}" data-fill-box-form class="flex flex-col gap-1">
            @csrf
            <input type="hidden" name="stock_id" value="{{ $stock->id }}">
            <input type="hidden" name="page" value="{{ request()->integer('page', 1) }}">
            <label for="stock-{{ $stock->id }}-product-box" class="{{ $labelClasses }}">Vak</label>
            <select
                id="stock-{{ $stock->id }}-product-box"
                name="product_box_id"
                data-fill-box-select
                aria-label="Vak voor {{ $stock->product->name }} ({{ $stock->id }})"
                class="w-full rounded-md border border-accent bg-background-light px-2 py-1 text-xs focus:border-foreground-dark focus:outline-none disabled:opacity-60"
                @disabled($productBoxes->isEmpty())
            >
                <option value="">{{ $productBoxes->isEmpty() ? 'Geen vak vrij' : 'Kies een vak' }}</option>
                @foreach ($productBoxes as $productBox)
                    <option value="{{ $productBox->id }}">Vak {{ $productBox->order }}</option>
                @endforeach
            </select>
            <noscript>
                <button
                    type="submit"
                    class="w-full rounded-md border border-foreground-dark px-2 py-1 text-xs text-foreground-dark transition hover:bg-foreground-dark hover:text-background-light disabled:cursor-not-allowed disabled:border-accent disabled:text-text/40 disabled:hover:bg-transparent"
                    @disabled($productBoxes->isEmpty())
                >
                    In vak plaatsen
                </button>
            </noscript>
        </form>
    @endif
</article>
