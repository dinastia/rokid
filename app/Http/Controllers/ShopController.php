<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class ShopController extends Controller
{
    public function index()
    {
        $product = Product::where('active', true)->firstOrFail();
        return view('shop.index', compact('product'));
    }

    public function show(Product $product)
    {
        abort_if(!$product->active, 404);
        return view('shop.show', compact('product'));
    }
}
