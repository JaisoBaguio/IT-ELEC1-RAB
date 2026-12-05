<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems.menuItem')
            ->latest()
            ->get();

        $statuses = [
            'Pending',
            'Preparing',
            'Ready for Pickup',
            'Completed',
        ];

        return view('admin.orders.index', compact(
            'orders',
            'statuses'
        ));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Preparing,Ready for Pickup,Completed',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order status updated successfully!');
    }
}
