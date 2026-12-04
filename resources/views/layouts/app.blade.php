<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Home') | Cusina Libre</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('partials.header')

    @include('partials.navbar')

    <main class="container">

        @if(session('success'))
            <div class="alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

    @include('partials.footer')

</body>
</html>