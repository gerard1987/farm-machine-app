@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products */
    $columns = [
        ['key' => 'id', 'label' => 'Id', 'type' => 'number'],
        ['key' => 'name', 'label' => 'Product', 'linkKey' => 'show_url'],
        ['key' => 'product_type', 'label' => 'Type'],
        ['key' => 'amount', 'label' => 'Inhoud', 'type' => 'number'],
        ['key' => 'unit', 'label' => 'Eenheid'],
        ['key' => 'price', 'label' => 'Prijs', 'type' => 'currency'],
        ['key' => 'updated_at', 'label' => 'Aangepast', 'type' => 'date'],
        ['key' => 'actions', 'label' => 'Acties', 'type' => 'actions'],
    ];

    $rows = $products->map(fn (\App\Models\Product $product): array => [
        'id' => $product->id,
        'name' => $product->name,
        'show_url' => route('management.products.show', $product),
        'product_type' => $product->productType?->name,
        'amount' => $product->amount,
        'unit' => $product->productType?->unit,
        'price' => $product->price,
        'updated_at' => $product->updated_at,
        'actions' => [
            ['label' => 'Bekijken', 'url' => route('management.products.show', $product)],
            ['label' => 'Bewerken', 'url' => route('management.products.edit', $product)],
        ],
    ]);
@endphp

<x-layouts.management title="Producten" description="Beheer het assortiment: bekijk, bewerk of voeg producten toe.">
    <x-slot:actions>
        <a href="{{ route('management.products.create') }}" class="inline-flex items-center gap-1.5 rounded-md bg-foreground-dark px-4 py-2 text-sm font-semibold text-background-light hover:bg-foreground-dark/90">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
            </svg>
            Nieuw product
        </a>
    </x-slot:actions>

    <x-report
        id="management-products"
        title="Producten"
        :is-title-visible="false"
        :columns="$columns"
        :rows="$rows"
        empty-message="Er zijn nog geen producten."
    />
</x-layouts.management>
