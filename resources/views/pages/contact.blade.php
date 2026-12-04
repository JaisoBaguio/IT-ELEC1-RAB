@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')

<section class="page-heading">
    <span class="eyebrow">GET IN TOUCH</span>
    <h1>Contact Us</h1>
    <p>Send us your inquiries, suggestions or feedback.</p>
</section>

<section class="content-panel contact-panel">

    <form method="POST"
          action="{{ route('contact.store') }}"
          novalidate>

        @csrf

        <div class="form-group">

            <label for="name">Full Name</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter your full name"
                   required>

            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror

        </div>

        <div class="form-group">

            <label for="email">Email Address</label>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email"
                   required>

            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror

        </div>

        <div class="form-group">

            <label for="message">Message</label>

            <textarea id="message"
                      name="message"
                      rows="6"
                      placeholder="Write your message here"
                      required>{{ old('message') }}</textarea>

            @error('message')
                <span class="error">{{ $message }}</span>
            @enderror

        </div>

        <button type="submit" class="btn">
            Send Message
        </button>

    </form>

</section>

@endsection