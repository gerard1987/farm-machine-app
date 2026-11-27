@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Stock> $soldStocks */
    $columns = [
        ['key' => 'id', 'label' => 'Id', 'type' => 'number'],
        ['key' => 'product', 'label' => 'Product'],
        ['key' => 'product_type', 'label' => 'Type'],
        ['key' => 'price', 'label' => 'Prijs', 'type' => 'currency'],
        ['key' => 'sold_at', 'label' => 'Verkocht op', 'type' => 'date'],
    ];

    $rows = $soldStocks->map(fn (\App\Models\Stock $stock): array => [
        'id' => $stock->id,
        'product' => $stock->product->name,
        'product_type' => $stock->product->productType?->name,
        'price' => $stock->product->price,
        'sold_at' => $stock->sold_at,
    ]);
@endphp

<x-layouts.report :title="$report['title']" :description="$report['description']" :reports="$reports">
    <x-report
        id="report-sales"
        :title="$report['title']"
        :is-title-visible="false"
        :columns="$columns"
        :rows="$rows"
        empty-message="Er is nog niets verkocht."
    />
</x-layouts.report>
