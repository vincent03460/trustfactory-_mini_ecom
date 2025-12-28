<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class AddToCart extends Component
{
    public Product $product;

    public int $quantity = 1;

    public function mount(Product $product): void
    {
        $this->product = $product->fresh();
    }

    public function addToCart(): void
    {
        try {
            if (! Auth::check()) {
                $this->dispatch('toast', type: 'error', message: 'Please login to add items to cart');

                return;
            }

            // Refresh product to get latest stock
            $this->product->refresh();

            if ($this->product->stock_quantity <= 0) {
                $this->dispatch('toast', type: 'error', message: 'This product is out of stock');

                return;
            }

            if ($this->quantity < 1) {
                $this->quantity = 1;
            }

            if ($this->quantity > $this->product->stock_quantity) {
                $this->dispatch('toast', type: 'error', message: "Insufficient stock. Only {$this->product->stock_quantity} available");

                return;
            }

            $cartService = new CartService;
            $cartItem = $cartService->addItem(Auth::id(), $this->product->id, $this->quantity);

            $this->dispatch('cart-updated');
            $this->dispatch('toast', type: 'success', message: 'Product added to cart successfully');
            $this->quantity = 1;
        } catch (\Exception $e) {
            Log::error('Failed to add product to cart', [
                'user_id' => Auth::id(),
                'product_id' => $this->product->id ?? null,
                'quantity' => $this->quantity,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $errorMessage = 'Failed to add product to cart';
            if (str_contains($e->getMessage(), 'Insufficient stock')) {
                $errorMessage = $e->getMessage();
            }

            $this->dispatch('toast', type: 'error', message: $errorMessage);
        }
    }

    public function incrementQuantity(): void
    {
        if ($this->quantity < $this->product->stock_quantity) {
            $this->quantity++;
        }
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
