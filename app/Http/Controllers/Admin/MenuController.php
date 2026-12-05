<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class MenuController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::with('category')
            ->orderBy('name')
            ->get();

        return view('admin.menu.index', compact('menuItems'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMenuItem($request);

        MenuItem::create($validated);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu item added successfully!');
    }

    public function edit(MenuItem $menu)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menu.edit', [
            'menuItem' => $menu,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, MenuItem $menu)
    {
        $validated = $this->validateMenuItem($request);

        $menu->update($validated);

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu item updated successfully!');
    }

    public function destroy(MenuItem $menu)
    {
        // Preserve menu items referenced by existing orders.
        if ($menu->orderItems()->exists()) {
            return redirect()
                ->route('admin.menu.index')
                ->with(
                    'error',
                    'This item has existing orders. Set it as unavailable instead.'
                );
        }

        try {
            $menu->delete();
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23000') {
                throw $exception;
            }

            return redirect()
                ->route('admin.menu.index')
                ->with('error', 'This menu item cannot be deleted.');
        }

        return redirect()
            ->route('admin.menu.index')
            ->with('success', 'Menu item deleted successfully!');
    }

    private function validateMenuItem(Request $request): array
    {
        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0.01|max:999999.99|decimal:0,2',
            'servings_left' => 'required|integer|min:0|max:10000',
            'is_available' => 'required|boolean',
        ]);
    }
}
