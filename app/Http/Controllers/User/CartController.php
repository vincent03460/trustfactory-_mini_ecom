<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserCartRequest;
use App\Services\CartService;

class CartController extends Controller
{
    public function index()
    {
        return view('user.cart.index');
    }

    public function store(StoreUserCartRequest $request)
    {
        $cartService = new CartService;
        $success = $cartService->checkout($request->user()->id);

        if (! $success) {
            return redirect()->route('cart.index')->with('error', 'Failed to checkout');
        }

        return redirect()->route('orders.index')->with('success', 'Cart created successfully');
    }
}
