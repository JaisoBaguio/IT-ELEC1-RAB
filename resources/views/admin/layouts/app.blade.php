
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Cusina Libre Admin</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">
</head>

<body>

<div class="admin-wrapper">

    <aside class="admin-sidebar">

        <h2>Cusina Libre</h2>
        <p>Administration</p>

        <nav class="admin-nav">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.menu.index') }}"
               class="{{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                Manage Menu
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                Manage Orders
            </a>

            <a href="{{ route('home') }}">
                View Website
            </a>

            <a href="{{ route('api.catalog') }}"
               target="_blank" rel="noopener">
                View JSON API
            </a>

        </nav>

        <form method="POST"
              action="{{ route('admin.logout') }}">

            @csrf

            <button type="submit" class="btn">
                Logout
            </button>

        </form>

    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <span>Administrator Panel</span>

            <strong>{{ auth()->user()->name }}</strong>
        </header>

        @if(session('success'))

            <div class="alert-success" role="status">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="alert-error" role="alert">
                {{ session('error') }}
            </div>

        @endif

        @if($errors->any())

            <div class="alert-error" role="alert">

                <strong>Please correct the following:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        @yield('content')

    </main>

</div>

</body>
</html>
