<?php

namespace App\Http\Controllers;

use App\Models\FarmMachine;
use App\Models\ProductBox;
use App\Models\ProductType;
use App\Models\Stock;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    private const STOCK_PER_PAGE = 20;

    /**
     * Show the products in stock, paginated, and the current filling of the farm machine.
     */
    public function index(Request $request): View
    {
        return view('inventory', [
            'stocks' => $this->stockPage($request->integer('page', 1)),
            'boxes' => $this->farmMachine()->productBoxes()->with('product')->orderBy('order')->get(),
            'productTypes' => $this->productTypes(),
        ]);
    }

    /**
     * Choose the type of product an empty farm machine box is meant for.
     */
    public function updateBoxProductType(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'vak' => ['required', 'integer', 'min:1'],
            'product_type_id' => ['nullable', 'integer', Rule::exists(ProductType::class, 'id')],
        ]);

        $productBox = $this->findProductBox((int) $validated['vak']);

        if ($productBox->stock_id !== null) {
            throw ValidationException::withMessages([
                'product_type_id' => 'Het producttype van vak '.$productBox->order.' kan alleen veranderen als het vak leeg is.',
            ]);
        }

        $productBox->update(['product_type_id' => $validated['product_type_id'] ?? null]);
        $productBox->load('productType');

        return $this->productBoxResponse(
            $request,
            $productBox,
            $productBox->productType === null
                ? 'Vak '.$productBox->order.' heeft geen producttype meer.'
                : 'Vak '.$productBox->order.' is voor '.$productBox->productType->name.'.',
        );
    }

    /**
     * Move a stock item from storage into an empty farm machine box of the same product type.
     */
    public function fillBox(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'stock_id' => ['required', 'integer'],
            'vak' => ['required', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $productBox = $this->findProductBox((int) $validated['vak']);
        $stock = Stock::with('product.productType')->find($validated['stock_id']);

        if ($stock === null || ! $stock->isInStorage()) {
            throw ValidationException::withMessages(['stock_id' => 'Dit product is niet meer op voorraad.']);
        }

        if ($productBox->stock_id !== null) {
            throw ValidationException::withMessages(['vak' => 'Vak '.$productBox->order.' is al gevuld.']);
        }

        if ($productBox->productType === null) {
            throw ValidationException::withMessages(['vak' => 'Kies eerst een producttype voor vak '.$productBox->order.'.']);
        }

        if ($productBox->product_type_id !== $stock->product->product_type_id) {
            throw ValidationException::withMessages([
                'stock_id' => $stock->product->name.' is '.$stock->product->productType->name
                    .' en past niet in vak '.$productBox->order.', dat is voor '.$productBox->productType->name.'.',
            ]);
        }

        try {
            $isBoxFilled = ProductBox::whereKey($productBox->id)
                ->whereNull('stock_id')
                ->update(['stock_id' => $stock->id]) === 1;
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['stock_id' => 'Dit product is niet meer op voorraad.']);
        }

        if (! $isBoxFilled) {
            throw ValidationException::withMessages(['vak' => 'Vak '.$productBox->order.' is al gevuld.']);
        }

        $page = (int) ($validated['page'] ?? 1);

        return $this->productBoxResponse(
            $request,
            $productBox->refresh(),
            $stock->product->name.' is in vak '.$productBox->order.' gelegd.',
            ['stockList' => view('inventory.stock-list', ['stocks' => $this->stockPage($page)])->render()],
            $page,
        );
    }

    /**
     * Take the stock item out of a farm machine box and put it back in storage.
     */
    public function emptyBox(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'vak' => ['required', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $productBox = $this->findProductBox((int) $validated['vak']);
        $stock = $productBox->stock()->with('product')->first();

        $isEmptied = $stock !== null && ProductBox::whereKey($productBox->id)
            ->where('stock_id', $stock->id)
            ->update(['stock_id' => null]) === 1;

        if (! $isEmptied) {
            throw ValidationException::withMessages(['vak' => 'Vak '.$productBox->order.' is al leeg.']);
        }

        $page = (int) ($validated['page'] ?? 1);

        return $this->productBoxResponse(
            $request,
            $productBox->refresh(),
            $stock->product->name.' is uit vak '.$productBox->order.' gehaald en terug op voorraad.',
            ['stockList' => view('inventory.stock-list', ['stocks' => $this->stockPage($page)])->render()],
            $page,
        );
    }

    /**
     * Respond with the re-rendered box for asynchronous requests, or redirect back to the inventory page.
     *
     * @param  array<string, string>  $extraData
     */
    private function productBoxResponse(
        Request $request,
        ProductBox $productBox,
        string $message,
        array $extraData = [],
        int $page = 1,
    ): JsonResponse|RedirectResponse {
        if (! $request->expectsJson()) {
            return redirect()->route('inventory', ['page' => $page]);
        }

        $productBox->load('product');

        return response()->json([
            'boxOrder' => $productBox->order,
            'message' => $message,
            'productBox' => Blade::render(
                '<x-farm-machine.product-box :number="$productBox->order" :product="$productBox->product" :product-type-id="$productBox->product_type_id" :product-types="$productTypes" :product-type-url="$productTypeUrl" :empty-box-url="$emptyBoxUrl" />',
                [
                    'productBox' => $productBox,
                    'productTypes' => $this->productTypes(),
                    'productTypeUrl' => route('inventory.box-product-type'),
                    'emptyBoxUrl' => route('inventory.empty-box'),
                ],
            ),
            ...$extraData,
        ]);
    }

    /**
     * Get a page of the stock in storage; when the page no longer exists, the last page is returned.
     *
     * @return LengthAwarePaginator<int, Stock>
     */
    private function stockPage(int $page): LengthAwarePaginator
    {
        $stocks = $this->stockQuery()->paginate(self::STOCK_PER_PAGE, page: $page);

        if ($stocks->isEmpty() && $page > 1) {
            $stocks = $this->stockQuery()->paginate(self::STOCK_PER_PAGE, page: $stocks->lastPage());
        }

        return $stocks->withPath(route('inventory'));
    }

    /**
     * @return Builder<Stock>
     */
    private function stockQuery(): Builder
    {
        return Stock::inStorage()->with('product.productType')->orderBy('id');
    }

    /**
     * @return Collection<int, ProductType>
     */
    private function productTypes(): Collection
    {
        return ProductType::orderBy('name')->get();
    }

    /**
     * Find a box of the farm machine by its order.
     */
    private function findProductBox(int $order): ProductBox
    {
        $productBox = $this->farmMachine()->productBoxes()->with('productType')->where('order', $order)->first();

        if ($productBox === null) {
            throw ValidationException::withMessages(['vak' => 'Dit vak bestaat niet.']);
        }

        return $productBox;
    }

    /**
     * Get the farm machine shown on the inventory page.
     */
    private function farmMachine(): FarmMachine
    {
        return FarmMachine::firstOrFail();
    }
}
