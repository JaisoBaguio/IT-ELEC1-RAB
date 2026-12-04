@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="hero">

    <span class="eyebrow">
        FRESH • LOCAL • AFFORDABLE
    </span>

    <h1>Lutong bahay,<br>para sa lahat.</h1>

    <p>
        Enjoy delicious Filipino comfort food
        at affordable prices. Discover your
        favorite dishes at Cusina Libre.
    </p>

    <a href="{{ route('menu') }}" class="btn">
        Explore Today's Menu
    </a>

</section>

<section class="section">

    <h2>Today's Favorites</h2>

    <p class="muted">
        Freshly prepared meals from our menu.
    </p>

    <div class="menu-grid">

        @forelse($featuredItems as $item)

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

            </article>

        @empty

            <p>No available dishes at the moment.</p>

        @endforelse

    </div>

    <a href="{{ route('menu') }}" class="btn">
        View Full Menu
    </a>

</section>

<section class="section">

    <h2>Why Cusina Libre?</h2>

    <div class="menu-grid">

        <article class="food-card">
            <h3>Filipino Favorites</h3>
            <p>Enjoy familiar home-style Filipino dishes.</p>
        </article>

        <article class="food-card">
            <h3>Affordable Meals</h3>
            <p>Discover food options for your everyday budget.</p>
        </article>

        <article class="food-card">
            <h3>Easy Menu Browsing</h3>
            <p>Check prices and available servings online.</p>
        </article>

    </div>

</section>

@endsection