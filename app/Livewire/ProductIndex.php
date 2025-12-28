<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductIndex extends Component
{
    public $products;

    public $user_id;

    public function mount($products = null)
    {
        $this->products = $products ?? Product::where('stock_quantity', '>', 0)->get();
        $this->user_id = Auth::user()->id;
    }

    public function render()
    {
        return view('livewire.product-index');
    }

    public function addToCart($productId)
    {
        try {
            $cartService = new CartService;
            $cartService->addItem($this->user_id, $productId);

            $this->dispatch('cart-updated');
            $this->dispatch('toast', type: 'success', message: 'Product added to cart successfully');
        } catch (\Exception $e) {
            $this->dispatch('toast', type: 'error', message: 'Failed to add product to cart');
        }
    }
}
