<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default filters
        $date = $request->input('date', now()->toDateString());
        $status = $request->input('status', 'all');

        // Base query
        $query = Order::whereDate('created_at', $date);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->get();

        // Totals only for active sales
        $totalSales = $orders->where('status', 'active')->sum('total');
        $totalOrders = $orders->count();

        return view('reports.index', compact('orders', 'totalSales', 'totalOrders', 'date', 'status'));
    }
}
