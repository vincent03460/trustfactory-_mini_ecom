<?php

namespace App\Livewire\Checkout;

use App\Models\CartItem;
use Livewire\Component;

class CheckoutItemRow extends Component
{
    public CartItem $item;

    public int $quantity;

    public function mount(CartItem $item): void
    {
        $this->item = $item->load('product');
        $this->quantity = $item->quantity;
    }

    // Quantity updates are disabled on checkout page
    // Users must update quantities in the cart before checkout

    public function getSubtotalProperty(): float
    {
        $product = $this->item->product;

        return $product ? ($product->price * $this->quantity) : 0;
    }

    public function render()
    {
        return view('livewire.checkout.checkout-item-row');
    }
}
