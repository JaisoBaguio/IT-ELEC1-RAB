
@extends('layouts.app')

@section('title', 'Track Order')

@section('content')

<section class="page-heading">
    <span class="eyebrow">ORDER TRACKING</span>
    <h1>Track Your Order</h1>
    <p>Enter your order reference number to check its status.</p>
</section>

<section class="content-panel">

    <form method="GET"
          action="{{ route('orders.status') }}"
          class="filter-form">

        <div class="form-group">

            <label for="reference">Order Reference Number</label>

            <input type="text"
                   name="reference"
                   id="reference"
                   value="{{ $reference }}"
                   placeholder="Enter your order reference">

            @error('reference')
                <span class="error">{{ $message }}</span>
            @enderror

        </div>

        <button type="submit" class="btn">
            Track Order
        </button>

    </form>

</section>

@if($order)

    <section class="section content-panel">

        <h2>Order Details</h2>

        <p>
            <strong>Reference Number:</strong>
            <span class="reference-number">
                {{ $order->reference_number }}
            </span>
        </p>

        <p>
            <strong>Pickup Time:</strong>
            {{ $order->pickup_time->format('F d, Y - h:i A') }}
        </p>

        <p>
            <strong>Order Status:</strong>

            <span class="status-label">
                {{ $order->status }}
            </span>
        </p>

        <h2>Ordered Items</h2>

        <div class="table-responsive">

            <table class="order-table">

                <thead>
                    <tr>
                        <th>Food Item</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($order->orderItems as $item)

                        <tr>
                            <td>{{ $item->menuItem->name }}</td>

                            <td>{{ $item->quantity }}</td>

                            <td>
                                ₱{{ number_format($item->unit_price, 2) }}
                            </td>

                            <td>
                                ₱{{ number_format($item->subtotal, 2) }}
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <h3>
            Total Amount:
            ₱{{ number_format($order->total_amount, 2) }}
        </h3>

        <p class="muted">
            Please keep your reference number private.
            Present it when collecting your order.
        </p>

        <a href="{{ route('orders.create') }}" class="btn">
            Place Another Order
        </a>

    </section>

@elseif($reference)

    <section class="section content-panel">
        <p class="error">
            Order not found. Please check your reference number.
        </p>
    </section>

@else

    <section class="section content-panel">
        <p>No order reference entered yet.</p>

        <a href="{{ route('orders.create') }}" class="btn">
            Place an Order
        </a>
    </section>

@endif

@endsection
