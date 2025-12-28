<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index()
    {
        return view('user.order.index');
    }

    public function show(Order $order)
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product']);

        return view('user.order.show', compact('order'));
    }

    public function invoice(Order $order)
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product', 'user']);

        $pdf = Pdf::loadView('user.order.invoice', compact('order'));

        return $pdf->download('invoice-'.str_pad($order->id, 6, '0', STR_PAD_LEFT).'.pdf');
    }
}
