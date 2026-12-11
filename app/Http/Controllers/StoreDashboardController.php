<?php

namespace App\Http\Controllers;

use App\Models\Order;

class StoreDashboardController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->latest()
            ->get();

        return view('store-dashboard', compact('orders'));
    }
}