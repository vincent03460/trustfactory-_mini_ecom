<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('stock_quantity', '>', 0)->get();

        return view('user.products.index', compact('products'));

    }

    public function show(Product $product)
    {
        return view('user.products.show', compact('product'));
    }
}
