
@extends('admin.layouts.app')

@section('title', 'Manage Orders')

@section('content')

<section class="page-heading">

    <span class="eyebrow">ORDER MANAGEMENT</span>

    <h1>Manage Orders</h1>

    <p>View customer orders and update their status.</p>

</section>

<section class="content-panel">

    <p>Total Orders: {{ $orders->count() }}</p>

    <div class="table-responsive">

        <table class="order-table">

            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Customer Details</th>
                    <th>Pickup Time</th>
                    <th>Ordered Items</th>
                    <th>Total</th>
                    <th>Current Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($orders as $order)

                    <tr>

                        <td class="reference-number">
                            {{ $order->reference_number }}
                        </td>

                        <td>
                            <strong>{{ $order->customer_name }}</strong>
                            <br>
                            {{ $order->phone }}
                        </td>

                        <td>
                            {{ $order->pickup_time->format('M d, Y - h:i A') }}
                        </td>

                        <td>

                            @foreach($order->orderItems as $item)

                                <div>
                                    {{ $item->menuItem->name }}
                                    × {{ $item->quantity }}
                                </div>

                            @endforeach

                        </td>

                        <td>
                            ₱{{ number_format($order->total_amount, 2) }}
                        </td>

                        <td>

                            <span class="status-label">
                                {{ $order->status }}
                            </span>

                        </td>

                        <td>

                            <form method="POST"
                                  action="{{ route('admin.orders.updateStatus', $order) }}"
                                  class="status-form">

                                @csrf
                                @method('PATCH')

                                <select name="status"
                                        aria-label="Order status">

                                    @foreach($statuses as $status)

                                        <option value="{{ $status }}"
                                            @selected($order->status == $status)>

                                            {{ $status }}

                                        </option>

                                    @endforeach

                                </select>

                                <button type="submit" class="btn">
                                    Update
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">No customer orders found.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection
