<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;

class ProductManagementController extends Controller
{
    /**
     * Show the overview of all products.
     */
    public function index(): View
    {
        return view('management.products.index', [
            'products' => Product::with('productType')->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form to create a product.
     */
    public function create(): View
    {
        return view('management.products.create', [
            'product' => new Product,
            'productTypes' => $this->productTypes(),
        ]);
    }

    /**
     * Store a new product.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $product = Product::create($request->validated());

        return redirect()
            ->route('management.products.show', $product)
            ->with('status', $product->name.' is toegevoegd.');
    }

    /**
     * Show a product with its stock counts.
     */
    public function show(Product $product): View
    {
        $product->load('productType')->loadCount([
            'stocks as in_storage_count' => fn ($query) => $query->inStorage(),
            'stocks as in_farm_machine_count' => fn ($query) => $query->whereNull('sold_at')->whereHas('productBox'),
            'stocks as sold_count' => fn ($query) => $query->whereNotNull('sold_at'),
        ]);

        return view('management.products.show', [
            'product' => $product,
            'canBeDeleted' => $this->canBeDeleted($product),
        ]);
    }

    /**
     * Show the form to edit a product.
     */
    public function edit(Product $product): View
    {
        return view('management.products.edit', [
            'product' => $product,
            'productTypes' => $this->productTypes(),
        ]);
    }

    /**
     * Update a product.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()
            ->route('management.products.show', $product)
            ->with('status', $product->name.' is opgeslagen.');
    }

    /**
     * Delete a product that has no stock items.
     *
     * Stock items are deleted together with their product, so a product with stock items is kept
     * to keep the sales history and the filling of the farm machine intact.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if (! $this->canBeDeleted($product)) {
            return redirect()
                ->route('management.products.show', $product)
                ->withErrors(['product' => $product->name.' heeft voorraad of verkopen en kan daarom niet verwijderd worden.']);
        }

        $product->delete();

        return redirect()
            ->route('management.products.index')
            ->with('status', $product->name.' is verwijderd.');
    }

    /**
     * Determine if the product can be deleted: only when it has no stock items.
     */
    private function canBeDeleted(Product $product): bool
    {
        return ! $product->stocks()->exists();
    }

    /**
     * @return Collection<int, ProductType>
     */
    private function productTypes(): Collection
    {
        return ProductType::orderBy('name')->get();
    }
}
