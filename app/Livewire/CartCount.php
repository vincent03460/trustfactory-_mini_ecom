<?php

namespace App\Livewire;

use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CartCount extends Component
{
    public int $count = 0;

    public function mount(): void
    {
        $this->loadCount();
    }

    #[On('cart-updated')]
    public function updateCount(): void
    {
        $this->loadCount();
    }

    protected function loadCount(): void
    {
        if (Auth::check()) {
            $cartService = new CartService;
            $this->count = $cartService->getItemCount(Auth::id());
        }
    }

    public function render()
    {
        return view('livewire.cart-count');
    }
}
