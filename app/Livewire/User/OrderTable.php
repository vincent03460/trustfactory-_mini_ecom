<?php

namespace App\Livewire\User;

use App\Models\Order;
use Livewire\Component;

class OrderTable extends Component
{
    public function render()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.user.order-table', [
            'orders' => $orders,
        ]);
    }
}
