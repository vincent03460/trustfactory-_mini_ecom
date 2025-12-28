<?php

namespace App\Livewire\Cart;

use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CartIndex extends Component
{
    public $cartItems = [];

    public float $total = 0;

    public function mount(): void
    {
        $this->loadCart();
    }

    #[On('cart-item-updated')]
    #[On('cart-item-removed')]
    public function refreshCart(): void
    {
        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    protected function loadCart(): void
    {
        if (! Auth::check()) {
            $this->cartItems = [];
            $this->total = 0;

            return;
        }

        $cartService = new CartService;
        $cart = $cartService->getCart(Auth::id());

        $this->cartItems = $cart->items()->with('product')->get();
        $this->calculateTotal();
    }

    protected function calculateTotal(): void
    {
        $this->total = $this->cartItems->sum(function ($item) {
            $product = $item->product;

            return $product ? ($product->price * $item->quantity) : 0;
        });
    }

    public function render()
    {
        return view('livewire.cart.cart-index');
    }
}
