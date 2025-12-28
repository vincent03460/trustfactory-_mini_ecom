<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        return view('user.checkout.index');
    }

    public function placeOrder(Request $request)
    {
        $cartService = new CartService;
        $result = $cartService->checkout(Auth::id());

        if ($result['success']) {
            return redirect()
                ->route('orders.show', $result['order_id'])
                ->with('success', $result['message']);
        }

        return redirect()
            ->route('checkout.index')
            ->with('error', $result['message']);
    }
}
