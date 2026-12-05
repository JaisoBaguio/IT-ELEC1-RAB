@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<section class="page-heading">

    <span class="eyebrow">ADMIN MANAGEMENT</span>

    <h1>Admin Dashboard</h1>

    <p>Welcome, {{ auth()->user()->name }}.</p>

</section>

<div class="menu-grid">

    <article class="food-card">
        <h3>Total Menu Items</h3>
        <div class="price">{{ $totalMenuItems }}</div>
    </article>

    <article class="food-card">
        <h3>Available Menu Items</h3>
        <div class="price">{{ $availableMenuItems }}</div>
    </article>

    <article class="food-card">
        <h3>Total Orders</h3>
        <div class="price">{{ $totalOrders }}</div>
    </article>

    <article class="food-card">
        <h3>Pending Orders</h3>
        <div class="price">{{ $pendingOrders }}</div>
    </article>

    <article class="food-card">
        <h3>Completed Orders</h3>
        <div class="price">{{ $completedOrders }}</div>
    </article>

    <article class="food-card">
        <h3>Contact Messages</h3>
        <div class="price">{{ $totalMessages }}</div>
    </article>

</div>

<section class="content-panel">

    <h2>Recent Orders</h2>

    <div class="table-responsive">

        <table class="order-table">

            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentOrders as $order)

                    <tr>
                        <td>{{ $order->reference_number }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>
                            ₱{{ number_format($order->total_amount, 2) }}
                        </td>
                        <td>{{ $order->status }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4">No orders found.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <form method="POST"
          action="{{ route('admin.logout') }}">

        @csrf

        <button type="submit" class="btn">
            Logout
        </button>

    </form>

</section>

@endsection