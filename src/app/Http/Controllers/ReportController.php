<?php

namespace App\Http\Controllers;

use App\Models\FarmMachine;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ReportController extends Controller
{
    /**
     * The management reports per route name; each report is shown by the view with the same name.
     *
     * @var array<string, array{title: string, description: string}>
     */
    private const REPORTS = [
        'reports.products' => [
            'title' => 'Producten',
            'description' => 'Alle producten in het assortiment met hun type, inhoud en prijs.',
        ],
        'reports.sales' => [
            'title' => 'Verkopen',
            'description' => 'Alle verkochte producten, de laatste verkoop bovenaan.',
        ],
        'reports.stock' => [
            'title' => 'Voorraad per product',
            'description' => 'Aantallen in de opslag, in de automaat en verkocht. De omzet is berekend met de huidige prijs.',
        ],
        'reports.product-boxes' => [
            'title' => 'Vakken van de automaat',
            'description' => 'Per vak het producttype en het product dat erin ligt.',
        ],
    ];

    /**
     * Show the overview of the management reports.
     */
    public function index(): View
    {
        return view('reports.index', ['reports' => $this->reports()]);
    }

    /**
     * Show every product in the assortment.
     */
    public function products(): View
    {
        return $this->reportView('reports.products', [
            'products' => Product::with('productType')->orderBy('name')->get(),
        ]);
    }

    /**
     * Show every stock item that has been sold, most recent sale first.
     */
    public function sales(): View
    {
        return $this->reportView('reports.sales', [
            'soldStocks' => Stock::whereNotNull('sold_at')->with('product.productType')->latest('sold_at')->get(),
        ]);
    }

    /**
     * Show per product how many items are in storage, in the farm machine and sold.
     */
    public function stock(): View
    {
        return $this->reportView('reports.stock', [
            'products' => Product::with('productType')
                ->withCount([
                    'stocks as in_storage_count' => fn (Builder $query) => $query->inStorage(),
                    'stocks as in_farm_machine_count' => fn (Builder $query) => $query->whereNull('sold_at')->whereHas('productBox'),
                    'stocks as sold_count' => fn (Builder $query) => $query->whereNotNull('sold_at'),
                ])
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Show every box of the farm machine with its product type and the product it holds.
     */
    public function productBoxes(): View
    {
        return $this->reportView('reports.product-boxes', [
            'productBoxes' => FarmMachine::first()?->productBoxes()->with(['productType', 'product'])->orderBy('order')->get()
                ?? new Collection,
        ]);
    }

    /**
     * Render the view of a report with its title, description and the links to the other reports.
     *
     * @param  string  $routeName  Route name of the report, which is also the name of its view.
     * @param  array<string, mixed>  $data
     */
    private function reportView(string $routeName, array $data): View
    {
        return view($routeName, [
            ...$data,
            'report' => self::REPORTS[$routeName],
            'reports' => $this->reports(),
        ]);
    }

    /**
     * Get every report with the url of its page.
     *
     * @return list<array{title: string, description: string, url: string, isActive: bool}>
     */
    private function reports(): array
    {
        return collect(self::REPORTS)
            ->map(fn (array $report, string $routeName): array => [
                ...$report,
                'url' => route($routeName),
                'isActive' => request()->routeIs($routeName),
            ])
            ->values()
            ->all();
    }
}
