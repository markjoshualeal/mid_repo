<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $totalProducts = Product::count();
        $lowStock = Product::where('stock', '<', 5)->count();
        $todayOrders = Order::whereDate('created_at', $today)->where('status', 'active')->count();
        $todaySales = Order::whereDate('created_at', $today)->where('status', 'active')->sum('total');
        $cancelledToday = Order::whereDate('created_at', $today)->where('status', 'cancelled')->count();

        return view('dashboard.index', compact(
            'totalProducts', 'lowStock', 'todayOrders', 'todaySales', 'cancelledToday'
        ));
    }
}
