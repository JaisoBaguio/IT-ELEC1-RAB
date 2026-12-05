<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenuItems = MenuItem::count();

        $availableMenuItems = MenuItem::where(
            'is_available', true
        )->where('servings_left', '>', 0)->count();

        $totalOrders = Order::count();

        $pendingOrders = Order::where(
            'status', 'Pending'
        )->count();

        $completedOrders = Order::where(
            'status', 'Completed'
        )->count();

        $totalMessages = ContactMessage::count();

        $recentOrders = Order::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMenuItems',
            'availableMenuItems',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalMessages',
            'recentOrders'
        ));
    }
}