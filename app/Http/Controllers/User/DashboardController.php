<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

        $user = Auth::user();

        // Total orders count
        $totalOrders = $user->orders()->count();

        // Total spent
        $totalSpent = $user->orders()
            ->whereIn('status', ['delivered', 'shipped', 'processing', 'pending'])
            ->sum('total_amount');

        // Pending orders count
        $pendingOrders = $user->orders()
            ->where('status', 'pending')
            ->count();

        // Cart items count
        $cartItemsCount = $user->cart?->items()->sum('quantity') ?? 0;

        // Recent orders (last 5)
        $recentOrders = $user->orders()
            ->with(['items.product'])
            ->latest()
            ->limit(5)
            ->get();

        // Orders by status
        $ordersByStatus = $user->orders()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return view('dashboard', compact(
            'totalOrders',
            'totalSpent',
            'pendingOrders',
            'cartItemsCount',
            'recentOrders',
            'ordersByStatus'
        ));
    }
}
