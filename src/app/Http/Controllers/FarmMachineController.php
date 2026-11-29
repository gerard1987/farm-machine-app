<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\FarmMachine;
use App\Models\Product;
use App\Models\ProductBox;
use App\Models\Stock;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FarmMachineController extends Controller
{
    /**
     * Session key holding the ids of the stock items in the shopping cart.
     */
    private const SHOPPING_CART_SESSION_KEY = 'farm_machine.shopping_cart';

    /**
     * Show the farm machine with its product boxes, payment panel and shopping cart.
     */
    public function show(Request $request): View
    {
        $boxes = $this->productBoxes();
        $selectedBox = $boxes->firstWhere('id', $request->integer('product_box_id'));

        return view('farm-machine', [
            'boxes' => $boxes,
            'selectedBox' => $selectedBox,
            'paymentStatus' => $this->paymentStatus($request, $selectedBox),
            'shoppingCartProducts' => $this->shoppingCartProducts($request),
        ]);
    }

    /**
     * Render only the payment panel for the selected box, so the page can update it asynchronously.
     */
    public function paymentPanel(Request $request): View
    {
        $selectedBox = $this->findProductBox($request->integer('product_box_id'));

        return view('farm-machine.payment-panel', [
            'boxes' => $this->productBoxes(),
            'selectedBox' => $selectedBox,
            'paymentStatus' => $this->paymentStatus($request, $selectedBox),
        ]);
    }

    /**
     * Pay for the product in the selected box.
     *
     * The payment is simulated: it is received immediately and stored as a transaction of the current session.
     * Only one session can pay for a stock item; the stock item is locked while paying, so two simultaneous
     * payments can not both be received.
     */
    public function pay(Request $request): JsonResponse|RedirectResponse
    {
        $productBox = $this->validatedFilledProductBox($request);

        if ($this->paymentStatus($request, $productBox) !== PaymentStatus::Open) {
            throw ValidationException::withMessages(['product_box_id' => 'Het product in dit vak is al betaald.']);
        }

        $sessionId = $request->session()->getId();

        $isPaidByOtherSession = DB::transaction(function () use ($productBox, $sessionId): bool {
            Stock::whereKey($productBox->stock_id)->lockForUpdate()->first();

            $isPaidByOtherSession = Transaction::where('stock_id', $productBox->stock_id)
                ->where('session_id', '!=', $sessionId)
                ->where('payment_status', PaymentStatus::Received)
                ->exists();

            if (! $isPaidByOtherSession) {
                Transaction::updateOrCreate(
                    ['stock_id' => $productBox->stock_id, 'session_id' => $sessionId],
                    ['payment_status' => PaymentStatus::Received],
                );
            }

            return $isPaidByOtherSession;
        });

        if ($isPaidByOtherSession) {
            throw ValidationException::withMessages(['product_box_id' => 'Het product in dit vak is al door een andere klant betaald.']);
        }

        return $this->checkoutResponse($request, $productBox);
    }

    /**
     * Take the paid product out of the selected box, mark its stock item as sold and put it in the shopping cart.
     */
    public function takeOut(Request $request): JsonResponse|RedirectResponse
    {
        $productBox = $this->validatedFilledProductBox($request);

        if ($this->paymentStatus($request, $productBox) !== PaymentStatus::Received) {
            throw ValidationException::withMessages(['product_box_id' => 'Betaal eerst voordat je het product uitneemt.']);
        }

        $stock = $productBox->stock;

        $isTakenOut = DB::transaction(function () use ($productBox, $stock): bool {
            $isRemovedFromBox = ProductBox::whereKey($productBox->id)
                ->where('stock_id', $stock->id)
                ->update(['stock_id' => null]) === 1;

            if ($isRemovedFromBox) {
                $stock->update(['sold_at' => now()]);
            }

            return $isRemovedFromBox;
        });

        if (! $isTakenOut) {
            throw ValidationException::withMessages(['product_box_id' => 'Het product is al uit dit vak genomen.']);
        }

        $request->session()->push(self::SHOPPING_CART_SESSION_KEY, $stock->id);

        return $this->checkoutResponse($request, $productBox->refresh()->load('product'));
    }

    /**
     * Respond with the updated panel, cart and box for asynchronous requests, or redirect back to the page.
     */
    private function checkoutResponse(Request $request, ProductBox $productBox): JsonResponse|RedirectResponse
    {
        if (! $request->expectsJson()) {
            return redirect()->route('farm-machine', ['product_box_id' => $productBox->id]);
        }

        return response()->json([
            'productBoxId' => $productBox->id,
            'paymentPanel' => view('farm-machine.payment-panel', [
                'boxes' => $this->productBoxes(),
                'selectedBox' => $productBox,
                'paymentStatus' => $this->paymentStatus($request, $productBox),
            ])->render(),
            'shoppingCart' => view('farm-machine.shopping-cart', [
                'products' => $this->shoppingCartProducts($request),
            ])->render(),
            'productBox' => Blade::render(
                '<x-farm-machine.product-box :number="$number" :product-box-id="$productBoxId" :product="$product" :href="$href" :is-selected="true" />',
                [
                    'number' => $productBox->order,
                    'productBoxId' => $productBox->id,
                    'product' => $productBox->product,
                    'href' => route('farm-machine', ['product_box_id' => $productBox->id]),
                ],
            ),
        ]);
    }

    /**
     * Get the farm machine shown on the page.
     */
    private function farmMachine(): FarmMachine
    {
        return FarmMachine::firstOrFail();
    }

    /**
     * Get the product boxes of the farm machine with their product loaded, in machine order.
     *
     * @return Collection<int, ProductBox>
     */
    private function productBoxes(): Collection
    {
        return $this->farmMachine()->productBoxes()->with('product')->orderBy('order')->get();
    }

    /**
     * Find a product box of the farm machine by its id, with its product loaded.
     */
    private function findProductBox(int $productBoxId): ?ProductBox
    {
        return $this->farmMachine()->productBoxes()->with(['stock', 'product'])->whereKey($productBoxId)->first();
    }

    /**
     * Get the box from the request, which must contain a product.
     */
    private function validatedFilledProductBox(Request $request): ProductBox
    {
        $validated = $request->validate([
            'product_box_id' => ['required', 'integer', 'min:1'],
        ]);

        $productBox = $this->findProductBox((int) $validated['product_box_id']);

        if ($productBox?->product === null) {
            throw ValidationException::withMessages(['product_box_id' => 'Dit vak bevat geen product.']);
        }

        return $productBox;
    }

    /**
     * Get the payment status of the stock item in a box for the current client.
     *
     * Without a transaction of the current session for that stock item, the payment is still open.
     */
    private function paymentStatus(Request $request, ?ProductBox $productBox): PaymentStatus
    {
        if ($productBox?->stock_id === null) {
            return PaymentStatus::Open;
        }

        return Transaction::where('stock_id', $productBox->stock_id)
            ->where('session_id', $request->session()->getId())
            ->first()
            ?->payment_status
            ?? PaymentStatus::Open;
    }

    /**
     * Get the products in the shopping cart of the current client, once per stock item taken out.
     *
     * @return Collection<int, Product>
     */
    private function shoppingCartProducts(Request $request): Collection
    {
        return Stock::with('product.productType')
            ->whereIn('id', $request->session()->get(self::SHOPPING_CART_SESSION_KEY, []))
            ->orderBy('id')
            ->get()
            ->map(fn (Stock $stock): Product => $stock->product)
            ->toBase();
    }
}
