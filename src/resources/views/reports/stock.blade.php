@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> $products */
    $columns = [
        ['key' => 'product', 'label' => 'Product'],
        ['key' => 'product_type', 'label' => 'Type'],
        ['key' => 'price', 'label' => 'Prijs', 'type' => 'currency'],
        ['key' => 'in_storage', 'label' => 'Op voorraad', 'type' => 'number'],
        ['key' => 'in_farm_machine', 'label' => 'In automaat', 'type' => 'number'],
        ['key' => 'sold', 'label' => 'Verkocht', 'type' => 'number'],
        ['key' => 'revenue', 'label' => 'Omzet', 'type' => 'currency'],
    ];

    $rows = $products->map(fn (\App\Models\Product $product): array => [
        'product' => $product->name,
        'product_type' => $product->productType?->name,
        'price' => $product->price,
        'in_storage' => $product->in_storage_count,
        'in_farm_machine' => $product->in_farm_machine_count,
        'sold' => $product->sold_count,
        'revenue' => $product->sold_count * (float) $product->price,
    ]);
@endphp

<x-layouts.report :title="$report['title']" :description="$report['description']" :reports="$reports">
    <x-report
        id="report-stock"
        :title="$report['title']"
        :is-title-visible="false"
        :columns="$columns"
        :rows="$rows"
        empty-message="Er zijn nog geen producten."
    />
</x-layouts.report>
