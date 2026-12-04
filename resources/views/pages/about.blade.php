@extends('layouts.app')

@section('title', 'About')

@section('content')

<section class="page-heading">
    <span class="eyebrow">OUR STORY</span>
    <h1>About Cusina Libre</h1>
    <p>Your neighborhood carinderia.</p>
</section>

<section class="content-panel">

    <h2>Who We Are</h2>

    <p>
        Cusina Libre is a neighborhood carinderia
        focused on serving affordable Filipino meals
        to students, workers, residents and regular
        customers.
    </p>

    <h2>Our Mission</h2>

    <p>
        To make everyday Filipino meals accessible
        and convenient for the local community.
    </p>

    <h2>Our Vision</h2>

    <p>
        To provide a convenient dining experience
        through technology while preserving the
        familiar atmosphere of a traditional
        Filipino carinderia.
    </p>

    <h2>Our Online System</h2>

    <p>
        This website allows customers to browse
        the menu, check food prices, view available
        servings and send inquiries.
    </p>

    <a href="{{ route('menu') }}" class="btn">
        Browse Our Menu
    </a>

</section>

@endsection