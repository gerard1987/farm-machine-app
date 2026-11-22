<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    /**
     * Show an overview of all products.
     */
    public function __invoke(): View
    {
        return view('products', [
            'products' => Product::with('productType')->orderBy('name')->get(),
        ]);
    }
}
