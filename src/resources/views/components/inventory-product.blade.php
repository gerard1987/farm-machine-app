@php
    $labelClasses = 'text-xs font-semibold xl:sr-only';
    $fieldClasses = 'w-full rounded-md border border-accent bg-background-light px-2 py-1 text-xs focus:border-foreground-dark focus:outline-none';
    $buttonClasses = 'rounded-full border border-text px-3 py-1 text-xs hover:border-foreground-dark hover:text-foreground-dark';
@endphp

<article {{ $attributes->class([
    'grid grid-cols-2 gap-3 rounded-md border border-accent p-4 sm:grid-cols-4',
    'xl:items-center xl:gap-2 xl:rounded-none xl:border-0 xl:border-b xl:px-2 xl:py-1.5',
    \App\View\Components\InventoryProduct::ROW_COLUMNS,
]) }}>
    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Product ID</span>
        <span class="text-xs">{{ $product['id'] }}</span>
    </div>

    <div class="col-span-1 flex flex-col gap-1 sm:col-span-3 xl:col-span-1">
        <label for="{{ $fieldId('name') }}" class="{{ $labelClasses }}">Naam</label>
        <input id="{{ $fieldId('name') }}" type="text" name="{{ $fieldName('name') }}" value="{{ $product['name'] }}" class="{{ $fieldClasses }}">
    </div>

    <div class="flex flex-col gap-1">
        <label for="{{ $fieldId('price') }}" class="{{ $labelClasses }}">Prijs</label>
        <input id="{{ $fieldId('price') }}" type="number" name="{{ $fieldName('price') }}" value="{{ $priceValue() }}" step="0.01" min="0" class="{{ $fieldClasses }}">
    </div>

    <div class="flex flex-col gap-1">
        <label for="{{ $fieldId('type') }}" class="{{ $labelClasses }}">Type</label>
        <select id="{{ $fieldId('type') }}" name="{{ $fieldName('type') }}" class="{{ $fieldClasses }}">
            @foreach ($productTypes as $productType)
                <option value="{{ $productType }}" @selected($productType === $product['type'])>{{ $productType }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1">
        <label for="{{ $fieldId('box_number') }}" class="{{ $labelClasses }}">Product vak ID</label>
        <select id="{{ $fieldId('box_number') }}" name="{{ $fieldName('box_number') }}" class="{{ $fieldClasses }}">
            <option value="" @selected($product['box_number'] === null)>-</option>
            @foreach ($boxNumbers as $boxNumber)
                <option value="{{ $boxNumber }}" @selected($boxNumber === $product['box_number'])>{{ $boxNumber }}</option>
            @endforeach
        </select>
    </div>

    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Aangemaakt</span>
        <span class="text-xs">{{ $formattedDate($product['created_at']) }}</span>
    </div>

    <div class="flex flex-col gap-1">
        <span class="{{ $labelClasses }}">Aangepast</span>
        <span class="text-xs">{{ $formattedDate($product['updated_at']) }}</span>
    </div>

    <div class="col-span-full flex flex-wrap justify-end gap-2 xl:col-span-1">
        <button type="button" class="{{ $buttonClasses }}">Bekijken</button>
        <button type="button" class="{{ $buttonClasses }}">Bijwerken</button>
        <button type="button" class="{{ $buttonClasses }}">Verwijderen</button>
        <button type="button" class="{{ $buttonClasses }} border-foreground-dark text-foreground-dark">Opslaan</button>
    </div>
</article>
