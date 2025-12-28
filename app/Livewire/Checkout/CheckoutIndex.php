<?php

namespace App\Livewire\Checkout;

use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CheckoutIndex extends Component
{
    public $cartItems = [];

    public float $total = 0;

    public function mount(): void
    {
        $this->loadCart();
    }

    #[On('checkout-item-updated')]
    public function refreshCart(): void
    {
        $this->loadCart();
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

        if ($cart->items->isEmpty()) {
            $this->redirect(route('cart.index'));

            return;
        }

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

    public function placeOrder(): void
    {
        try {
            $cartService = new CartService;
            $result = $cartService->checkout(Auth::id());

            if ($result['success']) {
                $this->dispatch('toast', type: 'success', message: $result['message']);
                $this->redirect(route('orders.show', $result['order_id']));
            } else {
                $this->dispatch('toast', type: 'error', message: $result['message'] ?? 'Failed to place order. Please try again.');

                // If there's insufficient stock, refresh cart to show updated quantities
                if (isset($result['insufficient_stock'])) {
                    $this->loadCart();
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to place order', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('toast', type: 'error', message: 'Failed to place order: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.checkout.checkout-index');
    }
}
