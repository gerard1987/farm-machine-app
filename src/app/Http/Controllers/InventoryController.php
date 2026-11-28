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
use Illuminate\Support\Collection as SupportCollection;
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
            ...$this->stockListData($request->integer('page', 1)),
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
            'product_box_id' => ['required', 'integer', 'min:1'],
            'product_type_id' => ['nullable', 'integer', Rule::exists(ProductType::class, 'id')],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $productBox = $this->findProductBox((int) $validated['product_box_id']);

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
            (int) ($validated['page'] ?? 1),
        );
    }

    /**
     * Move a stock item from storage into an empty farm machine box of the same product type.
     */
    public function fillBox(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'stock_id' => ['required', 'integer'],
            'product_box_id' => ['required', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $productBox = $this->findProductBox((int) $validated['product_box_id']);
        $stock = Stock::with('product.productType')->find($validated['stock_id']);

        if ($stock === null || ! $stock->isInStorage()) {
            throw ValidationException::withMessages(['stock_id' => 'Dit product is niet meer op voorraad.']);
        }

        if ($productBox->stock_id !== null) {
            throw ValidationException::withMessages(['product_box_id' => 'Vak '.$productBox->order.' is al gevuld.']);
        }

        if ($productBox->productType === null) {
            throw ValidationException::withMessages(['product_box_id' => 'Kies eerst een producttype voor vak '.$productBox->order.'.']);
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
            throw ValidationException::withMessages(['product_box_id' => 'Vak '.$productBox->order.' is al gevuld.']);
        }

        $page = (int) ($validated['page'] ?? 1);

        return $this->productBoxResponse(
            $request,
            $productBox->refresh(),
            $stock->product->name.' is in vak '.$productBox->order.' gelegd.',
            $page,
        );
    }

    /**
     * Take the stock item out of a farm machine box and put it back in storage.
     */
    public function emptyBox(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_box_id' => ['required', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $productBox = $this->findProductBox((int) $validated['product_box_id']);
        $stock = $productBox->stock()->with('product')->first();

        $isEmptied = $stock !== null && ProductBox::whereKey($productBox->id)
            ->where('stock_id', $stock->id)
            ->update(['stock_id' => null]) === 1;

        if (! $isEmptied) {
            throw ValidationException::withMessages(['product_box_id' => 'Vak '.$productBox->order.' is al leeg.']);
        }

        $page = (int) ($validated['page'] ?? 1);

        return $this->productBoxResponse(
            $request,
            $productBox->refresh(),
            $stock->product->name.' is uit vak '.$productBox->order.' gehaald en terug op voorraad.',
            $page,
        );
    }

    /**
     * Respond with the re-rendered box and stock list for asynchronous requests, or redirect back to the inventory page.
     *
     * The stock list is re-rendered as well, because a change to a box changes which boxes a stock item can be put in.
     */
    private function productBoxResponse(
        Request $request,
        ProductBox $productBox,
        string $message,
        int $page = 1,
    ): JsonResponse|RedirectResponse {
        if (! $request->expectsJson()) {
            return redirect()->route('inventory', ['page' => $page])->with('status', $message);
        }

        $productBox->load('product');

        return response()->json([
            'productBoxId' => $productBox->id,
            'message' => $message,
            'productBox' => Blade::render(
                '<x-farm-machine.product-box :number="$productBox->order" :product-box-id="$productBox->id" :product="$productBox->product" :product-type-id="$productBox->product_type_id" :product-types="$productTypes" :product-type-url="$productTypeUrl" :empty-box-url="$emptyBoxUrl" />',
                [
                    'productBox' => $productBox,
                    'productTypes' => $this->productTypes(),
                    'productTypeUrl' => route('inventory.box-product-type'),
                    'emptyBoxUrl' => route('inventory.empty-box'),
                ],
            ),
            'stockList' => view('inventory.stock-list', $this->stockListData($page))->render(),
        ]);
    }

    /**
     * Get the data the stock list view needs: a page of the stock and the empty boxes a stock item can be put in.
     *
     * @return array{stocks: LengthAwarePaginator<int, Stock>, emptyBoxesByProductType: SupportCollection<int, Collection<int, ProductBox>>}
     */
    private function stockListData(int $page): array
    {
        return [
            'stocks' => $this->stockPage($page),
            'emptyBoxesByProductType' => $this->emptyBoxesByProductType(),
        ];
    }

    /**
     * Get the empty farm machine boxes that have a product type, grouped by that product type id.
     *
     * @return SupportCollection<int, Collection<int, ProductBox>>
     */
    private function emptyBoxesByProductType(): SupportCollection
    {
        return $this->farmMachine()->productBoxes()
            ->whereNull('stock_id')
            ->whereNotNull('product_type_id')
            ->orderBy('order')
            ->get()
            ->groupBy('product_type_id');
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
     * Find a box of the farm machine by its id.
     */
    private function findProductBox(int $productBoxId): ProductBox
    {
        $productBox = $this->farmMachine()->productBoxes()->with('productType')->whereKey($productBoxId)->first();

        if ($productBox === null) {
            throw ValidationException::withMessages(['product_box_id' => 'Dit vak bestaat niet.']);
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
