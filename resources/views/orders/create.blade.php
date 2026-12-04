
@extends('layouts.app')

@section('title', 'Place Order')

@section('content')

<section class="page-heading">
    <span class="eyebrow">ORDER FOR PICKUP</span>
    <h1>Place Your Order</h1>
    <p>Reserve your favorite meals for pickup today.</p>
</section>

@if($errors->any())
    <div class="alert-error" role="alert">
        <strong>Please correct the following errors:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('orders.store') }}"
      novalidate>

    @csrf

    <section class="content-panel">

        <h2>Customer Details</h2>

        <div class="form-group">
            <label for="customer_name">Full Name</label>

            <input type="text"
                   name="customer_name"
                   id="customer_name"
                   value="{{ old('customer_name') }}"
                   placeholder="Enter your full name">

            @error('customer_name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">Contact Number</label>

            <input type="tel"
                   name="phone"
                   id="phone"
                   value="{{ old('phone') }}"
                   placeholder="09XXXXXXXXX">

            @error('phone')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="pickup_time">Pickup Date and Time</label>

            <input type="datetime-local"
                   name="pickup_time"
                   id="pickup_time"
                   min="{{ now('Asia/Manila')->format('Y-m-d\TH:i') }}"
                   max="{{ now('Asia/Manila')->endOfDay()->format('Y-m-d\TH:i') }}"
                   value="{{ old('pickup_time') }}">

            @error('pickup_time')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

    </section>

    <section class="section">

        <h2>Select Your Food</h2>

        <p class="muted">
            Enter the number of servings you wish to order.
            Leave unselected items at zero.
        </p>

        @error('items')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="menu-grid">

            @forelse($menuItems as $item)

                <article class="food-card">

                    <span class="category-label">
                        {{ $item->category->name }}
                    </span>

                    <h3>{{ $item->name }}</h3>

                    <p>{{ $item->description }}</p>

                    <div class="price">
                        ₱{{ number_format($item->price, 2) }}
                    </div>

                    <p class="stock">
                        {{ $item->servings_left }} servings available
                    </p>

                    <div class="form-group">

                        <label for="item_{{ $item->id }}">
                            Quantity
                        </label>

                        <input type="number"
                               id="item_{{ $item->id }}"
                               name="items[{{ $item->id }}]"
                               class="order-quantity"
                               data-price="{{ $item->price }}"
                               min="0"
                               max="{{ min($item->servings_left, 100) }}"
                               value="{{ old('items.' . $item->id, 0) }}">

                        @error('items.' . $item->id)
                            <span class="error">{{ $message }}</span>
                        @enderror

                    </div>

                </article>

            @empty

                <p>No food items are currently available.</p>

            @endforelse

        </div>

    </section>

    <section class="content-panel order-summary">

        <h2>Order Summary</h2>

        <p>Total Servings: <strong id="totalQuantity">0</strong></p>

        <h3>
            Total Amount:
            <span id="totalAmount">₱0.00</span>
        </h3>

        <p class="muted">Payment will be collected upon pickup.</p>

        <button type="submit" class="btn"
            @disabled($menuItems->isEmpty())>
            Confirm Pickup Order
        </button>

    </section>

</form>

<script>
    const quantities = document.querySelectorAll('.order-quantity');

    function updateTotal() {
        let total = 0;
        let count = 0;

        quantities.forEach(input => {
            const quantity = Number(input.value) || 0;
            const price = Number(input.dataset.price) || 0;

            if (quantity > 0) {
                count += quantity;
                total += quantity * price;
            }
        });

        document.getElementById('totalQuantity').textContent = count;

        document.getElementById('totalAmount').textContent =
            '₱' + total.toFixed(2);
    }

    quantities.forEach(input => {
        input.addEventListener('input', updateTotal);
    });

    updateTotal();
</script>

@endsection
