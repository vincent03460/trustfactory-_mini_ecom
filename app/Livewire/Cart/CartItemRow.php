<?php

namespace App\Livewire\Cart;

use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CartItemRow extends Component
{
    public CartItem $item;

    public int $quantity;

    public function mount(CartItem $item): void
    {
        $this->item = $item->load('product');
        $this->quantity = $item->quantity;
    }

    public function updatedQuantity(): void
    {
        $this->updateQuantity();
    }

    protected function updateQuantity(): void
    {
        try {
            if ($this->quantity < 1) {
                $this->quantity = 1;
            }

            $product = $this->item->product;
            $maxStock = $product ? $product->stock_quantity : 0;

            if (($maxStock > 0) && ($this->quantity > $maxStock)) {
                $this->dispatch('show-stock-warning', productName: $product->name ?? 'Product', stockQuantity: $maxStock);
                $this->quantity = $maxStock;
            }

            $cartService = new CartService;
            $cartService->updateQuantity(Auth::id(), $this->item->id, $this->quantity);

            $this->item->refresh();
            $this->dispatch('cart-item-updated');
        } catch (\Exception $e) {
            Log::error('Failed to update cart item quantity', [
                'cart_item_id' => $this->item->id,
                'quantity' => $this->quantity,
                'error' => $e->getMessage(),
            ]);

            $this->dispatch('toast', type: 'error', message: 'Failed to update quantity');
            $this->quantity = $this->item->quantity;
        }
    }

    public function remove(): void
    {
        try {
            $cartService = new CartService;
            $cartService->removeItem(Auth::id(), $this->item->id);

            $this->dispatch('cart-item-removed', itemId: $this->item->id);
        } catch (\Exception $e) {
            Log::error('Failed to remove cart item', [
                'cart_item_id' => $this->item->id,
                'error' => $e->getMessage(),
            ]);

            $this->dispatch('toast', type: 'error', message: 'Failed to remove item');
        }
    }

    public function getSubtotalProperty(): float
    {
        $product = $this->item->product;

        return $product ? ($product->price * $this->quantity) : 0;
    }

    public function render()
    {
        return view('livewire.cart.cart-item-row');
    }
}
