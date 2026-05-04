<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_orders' => $user->orders()->count(),
            'paid_orders' => $user->orders()->where('status', Order::STATUS_PAID)->count(),
            'total_spent' => $user->orders()->where('status', Order::STATUS_PAID)->sum('total'),
            'pending_orders' => $user->orders()->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_PROCESSING])->count(),
        ];

        $recentOrders = $user->orders()->with('items')->latest()->take(5)->get();

        return view('account.dashboard', compact('stats', 'recentOrders'));
    }
}
