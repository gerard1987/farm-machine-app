<?php

use App\Models\FarmMachine;
use App\Models\Product;
use App\Models\ProductBox;
use App\Models\ProductType;
use App\Models\Stock;
use App\View\Components\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('shows an overview that links to every report', function () {
    $this->get(route('reports'))
        ->assertOk()
        ->assertSee('Rapporten')
        ->assertSee(route('reports.products'))
        ->assertSee(route('reports.sales'))
        ->assertSee(route('reports.stock'))
        ->assertSee(route('reports.product-boxes'))
        ->assertDontSee('data-report-row', false);
});

it('shows each report on its own page with a sortable and searchable table', function (string $routeName, string $title, string $emptyMessage) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSee($title)
        ->assertSee('aria-current="page"', false)
        ->assertSee('data-report-search', false)
        ->assertSee('data-report-sort', false)
        ->assertSee($emptyMessage);
})->with([
    'products' => ['reports.products', 'Producten', 'Er zijn nog geen producten.'],
    'sales' => ['reports.sales', 'Verkopen', 'Er is nog niets verkocht.'],
    'stock' => ['reports.stock', 'Voorraad per product', 'Er zijn nog geen producten.'],
    'product boxes' => ['reports.product-boxes', 'Vakken van de automaat', 'De automaat heeft geen vakken.'],
]);

it('reports the sales, the stock counts per product and the filled boxes', function () {
    $eggs = ProductType::factory()->create(['name' => 'Zuivel']);
    $product = Product::factory()->for($eggs)->create(['name' => 'Scharreleieren', 'price' => 3.5]);
    $farmMachine = FarmMachine::factory()->create();

    Stock::factory()->for($product)->count(2)->create();
    Stock::factory()->for($product)->create(['sold_at' => Carbon::parse('2026-11-20 14:30')]);
    $stockInBox = Stock::factory()->for($product)->create();
    ProductBox::factory()->for($farmMachine)->create(['product_type_id' => $eggs->id, 'stock_id' => $stockInBox->id, 'order' => 1]);

    $document = new DOMDocument;
    @$document->loadHTML($this->get(route('reports.stock'))->assertOk()->getContent());
    $stockRow = (new DOMXPath($document))->query('//tr[@data-report-row]/td');
    $stockCells = collect($stockRow)->map(fn (DOMElement $cell) => trim($cell->textContent))->all();

    expect($stockCells)->toBe(['Scharreleieren', 'Zuivel', '€ 3,50', '2', '1', '1', '€ 3,50']);
    $this->get(route('reports.sales'))->assertOk()->assertSee('20-11-2026 14:30');
    $this->get(route('reports.product-boxes'))->assertOk()->assertSee('Gevuld');
});

it('formats cells and gives empty cells an empty sort value', function () {
    $report = new Report('Test', [
        ['key' => 'amount', 'label' => 'Aantal', 'type' => 'number'],
        ['key' => 'price', 'label' => 'Prijs', 'type' => 'currency'],
        ['key' => 'name', 'label' => 'Naam'],
    ], []);
    $row = ['amount' => 1234, 'price' => '1234.5', 'name' => null];

    expect($report->displayValue($row, $report->columns[0]))->toBe('1.234')
        ->and($report->displayValue($row, $report->columns[1]))->toBe('€ 1.234,50')
        ->and($report->sortValue($row, $report->columns[1]))->toBe('1234.5')
        ->and($report->displayValue($row, $report->columns[2]))->toBe('—')
        ->and($report->sortValue($row, $report->columns[2]))->toBe('')
        ->and($report->id)->toBe('report-test');
});

it('rejects an unknown column type', function () {
    new Report('Test', [['key' => 'name', 'label' => 'Naam', 'type' => 'colour']], []);
})->throws(InvalidArgumentException::class);

it('reports every product with its type, amount and price', function () {
    $dairy = ProductType::factory()->create(['name' => 'Zuivel', 'unit' => 'liter']);
    Product::factory()->for($dairy)->create(['name' => 'Volle melk', 'amount' => 1.5, 'price' => 1.95]);

    $document = new DOMDocument;
    @$document->loadHTML($this->get(route('reports.products'))->assertOk()->getContent());
    $cells = collect((new DOMXPath($document))->query('//tr[@data-report-row]/td'))
        ->map(fn (DOMElement $cell) => trim($cell->textContent))
        ->all();

    expect(array_slice($cells, 1, 5))->toBe(['Volle melk', 'Zuivel', '1,5', 'liter', '€ 1,95']);
});
