@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products */
    $columns = [
        ['key' => 'id', 'label' => 'Id', 'type' => 'number'],
        ['key' => 'name', 'label' => 'Product'],
        ['key' => 'product_type', 'label' => 'Type'],
        ['key' => 'amount', 'label' => 'Inhoud', 'type' => 'number'],
        ['key' => 'unit', 'label' => 'Eenheid'],
        ['key' => 'price', 'label' => 'Prijs', 'type' => 'currency'],
        ['key' => 'description', 'label' => 'Beschrijving'],
        ['key' => 'created_at', 'label' => 'Aangemaakt', 'type' => 'date'],
        ['key' => 'updated_at', 'label' => 'Aangepast', 'type' => 'date'],
    ];

    $rows = $products->map(fn (\App\Models\Product $product): array => [
        'id' => $product->id,
        'name' => $product->name,
        'product_type' => $product->productType?->name,
        'amount' => $product->amount,
        'unit' => $product->productType?->unit,
        'price' => $product->price,
        'description' => $product->description,
        'created_at' => $product->created_at,
        'updated_at' => $product->updated_at,
    ]);
@endphp

<x-layouts.report :title="$report['title']" :description="$report['description']" :reports="$reports">
    <x-report
        id="report-products"
        :title="$report['title']"
        :is-title-visible="false"
        :columns="$columns"
        :rows="$rows"
        empty-message="Er zijn nog geen producten."
    />
</x-layouts.report>
