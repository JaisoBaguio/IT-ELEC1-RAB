@extends('admin.layouts.app')

@section('title', 'Add Menu Item')

@section('content')

<section class="page-heading">

    <span class="eyebrow">CATALOG MANAGEMENT</span>

    <h1>Add Menu Item</h1>

    <p>Create a new food item for Cusina Libre.</p>

</section>

<section class="content-panel admin-form">

    <form method="POST"
          action="{{ route('admin.menu.store') }}"
          novalidate>

        @csrf

        @include('admin.menu.form')

    </form>

</section>

@endsection