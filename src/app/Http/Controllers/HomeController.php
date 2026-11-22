<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    private const PRODUCT_COUNT = 12;

    /**
     * Show the home page with a selection of the products.
     */
    public function __invoke(): View
    {
        return view('home', [
            'products' => Product::with('productType')->orderBy('name')->limit(self::PRODUCT_COUNT)->get(),
        ]);
    }
}
