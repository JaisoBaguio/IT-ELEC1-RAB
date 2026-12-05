@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')

<section class="page-heading">

    <span class="eyebrow">AUTHORIZED PERSONNEL ONLY</span>

    <h1>Administrator Login</h1>

    <p>Sign in to manage Cusina Libre.</p>

</section>

<section class="content-panel contact-panel">

    <form method="POST"
          action="{{ route('admin.login.submit') }}"
          novalidate>

        @csrf

        <div class="form-group">

            <label for="email">Email Address</label>

            <input type="email"
                   name="email"
                   id="email"
                   value="{{ old('email') }}"
                   placeholder="Administrator email"
                   required>

            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror

        </div>

        <div class="form-group">

            <label for="password">Password</label>

            <input type="password"
                   name="password"
                   id="password"
                   placeholder="Enter your password"
                   required>

            @error('password')
                <span class="error">{{ $message }}</span>
            @enderror

        </div>

        <button type="submit" class="btn">
            Login
        </button>

    </form>

</section>

@endsection