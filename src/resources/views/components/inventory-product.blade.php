@php
    $labelClasses = 'text-xs font-semibold md:sr-only';
@endphp

<article
    draggable="true"
    data-stock-item
    data-stock-id="{{ $stock->id }}"
    data-product-type-id="{{ $stock->product->product_type_id }}"
    {{ $attributes->class([
        'grid cursor-grab grid-cols-2 gap-3 rounded-md border border-accent p-4 transition-opacity hover:bg-background-dark active:cursor-grabbing sm:grid-cols-3',
        'md:items-center md:gap-2 md:rounded-none md:border-0 md:border-b md:px-2 md:py-2',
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
</article>
