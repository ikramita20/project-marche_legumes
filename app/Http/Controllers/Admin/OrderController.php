<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
{
    $orders = Order::with('user')->paginate(10); // 10 éléments par page
    return view('admin.orders.index', compact('orders'));
}

    public function show(Order $order)
    {
        return view('admin.orders.details', compact('order'));
    }
}
