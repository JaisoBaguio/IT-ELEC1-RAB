<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class CatalogApiController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::with('category')
            ->orderBy('name')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'category' => $item->category->name,
                    'description' => $item->description,
                    'price' => (float) $item->price,
                    'servings_left' => $item->servings_left,
                    'is_available' => (bool) (
                        $item->is_available &&
                        $item->servings_left > 0
                    ),
                ];
            });

        return response()->json([
            'success' => true,
            'total_items' => $menuItems->count(),
            'data' => $menuItems,
        ]);
    }
}