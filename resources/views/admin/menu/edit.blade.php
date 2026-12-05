@extends('admin.layouts.app')

@section('title', 'Edit Menu Item')

@section('content')

<section class="page-heading">

    <span class="eyebrow">CATALOG MANAGEMENT</span>

    <h1>Edit Menu Item</h1>

    <p>Update {{ $menuItem->name }}.</p>

</section>

<section class="content-panel admin-form">

    <form method="POST"
          action="{{ route('admin.menu.update', $menuItem) }}"
          novalidate>

        @csrf
        @method('PUT')

        @include('admin.menu.form')

    </form>

</section>

@endsection