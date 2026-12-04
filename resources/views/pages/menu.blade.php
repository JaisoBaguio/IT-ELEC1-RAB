@extends('layouts.app')

@section('title', 'Menu')

@section('content')

<section class="page-heading">
    <span class="eyebrow">OUR FOOD</span>
    <h1>Today's Menu</h1>
    <p>Browse our dishes and check available servings.</p>
</section>

<form method="GET"
      action="{{ route('menu') }}"
      class="filter-form">

    <div class="form-group">

        <label for="search">Search food</label>

        <input type="search"
               id="search"
               name="search"
               placeholder="Search dishes..."
               value="{{ request('search') }}">

        @error('search')
            <span class="error">{{ $message }}</span>
        @enderror

    </div>

    <div class="form-group">

        <label for="category">Category</label>

        <select name="category" id="category">

            <option value="">All Categories</option>

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    @selected(request('category') == $category->id)>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

        @error('category')
            <span class="error">{{ $message }}</span>
        @enderror

    </div>

    <button type="submit" class="btn">
        Search
    </button>

    <a href="{{ route('menu') }}" class="btn-secondary">
        Reset
    </a>

</form>

<p class="muted">
    {{ $menuItems->count() }} menu item(s) found.
</p>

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

            @if($item->is_available && $item->servings_left > 0)

                <p class="stock">
                    {{ $item->servings_left }} servings available
                </p>

            @else

                <p class="sold-out">
                    Sold Out / Unavailable
                </p>

            @endif

        </article>

    @empty

        <div class="content-panel">
            <p>No menu items match your search.</p>

            <a href="{{ route('menu') }}" class="btn">
                View All Menu Items
            </a>
        </div>

    @endforelse

</div>

@endsection