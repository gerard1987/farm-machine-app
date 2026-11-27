@php
    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductBox> $productBoxes */
    $columns = [
        ['key' => 'order', 'label' => 'Vak', 'type' => 'number'],
        ['key' => 'product_type', 'label' => 'Producttype'],
        ['key' => 'product', 'label' => 'Product'],
        ['key' => 'price', 'label' => 'Prijs', 'type' => 'currency'],
        ['key' => 'status', 'label' => 'Status'],
    ];

    $rows = $productBoxes->map(fn (\App\Models\ProductBox $productBox): array => [
        'order' => $productBox->order,
        'product_type' => $productBox->productType?->name,
        'product' => $productBox->product?->name,
        'price' => $productBox->product?->price,
        'status' => $productBox->stock_id === null ? 'Leeg' : 'Gevuld',
    ]);
@endphp

<x-layouts.report :title="$report['title']" :description="$report['description']" :reports="$reports">
    <x-report
        id="report-product-boxes"
        :title="$report['title']"
        :is-title-visible="false"
        :columns="$columns"
        :rows="$rows"
        empty-message="De automaat heeft geen vakken."
    />
</x-layouts.report>
