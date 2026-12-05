
@extends('admin.layouts.app')

@section('title', 'Manage Menu')

@section('content')

<section class="admin-page-heading">

    <div>
        <span class="eyebrow">CATALOG MANAGEMENT</span>
        <h1>Manage Menu</h1>
        <p>Manage food items, prices and available servings.</p>
    </div>

    <a href="{{ route('admin.menu.create') }}" class="btn">
        + Add Menu Item
    </a>

</section>

<section class="content-panel">

    <p>Total Menu Items: {{ $menuItems->count() }}</p>

    <div class="table-responsive">

        <table class="order-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Food Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Servings</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($menuItems as $item)

                    <tr>
                        <td>{{ $item->id }}</td>

                        <td>{{ $item->name }}</td>

                        <td>{{ $item->category->name }}</td>

                        <td>
                            ₱{{ number_format($item->price, 2) }}
                        </td>

                        <td>{{ $item->servings_left }}</td>

                        <td>

                            @if($item->is_available && $item->servings_left > 0)

                                <span class="admin-available">
                                    Available
                                </span>

                            @else

                                <span class="admin-unavailable">
                                    Unavailable
                                </span>

                            @endif

                        </td>

                        <td>

                            <div class="admin-actions">

                                <a href="{{ route('admin.menu.edit', $item) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.menu.destroy', $item) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this menu item?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7">No menu items found.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection
