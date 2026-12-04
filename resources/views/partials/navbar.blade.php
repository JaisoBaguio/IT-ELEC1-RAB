<nav class="navbar" aria-label="Main navigation">

    <a href="{{ route('home') }}"
       class="{{ request()->routeIs('home') ? 'active' : '' }}">
        Home
    </a>

    <a href="{{ route('about') }}"
       class="{{ request()->routeIs('about') ? 'active' : '' }}">
        About
    </a>

    <a href="{{ route('menu') }}"
       class="{{ request()->routeIs('menu') ? 'active' : '' }}">
        Menu
    </a>

    <a href="{{ route('orders.create') }}"
       class="{{ request()->routeIs('orders.create') ? 'active' : '' }}">
        Place Order
    </a>

    <a href="{{ route('orders.status') }}"
       class="{{ request()->routeIs('orders.status') ? 'active' : '' }}">
        Track Order
    </a>

    <a href="{{ route('contact') }}"
       class="{{ request()->routeIs('contact') ? 'active' : '' }}">
        Contact Us
    </a>

</nav>