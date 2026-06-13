<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'buyers' => User::where('role', 'buyer')->count(),
            'orders' => Order::count(),
            'revenue' => Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])->sum('grand_total'),
        ];

        $latestOrders = Order::query()->with('user')->latest()->limit(6)->get();
        $lowStockProducts = Product::query()->where('stock', '<=', 5)->orderBy('stock')->limit(8)->get();

        return view('admin.dashboard.index', compact('stats', 'latestOrders', 'lowStockProducts'));
    }
}
