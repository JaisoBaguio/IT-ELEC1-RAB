<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class PageController extends Controller
{
    public function home()
    {
        $featuredItems = MenuItem::with('category')
            ->where('is_available', true)
            ->where('servings_left', '>', 0)
            ->take(3)
            ->get();

        return view('pages.home', compact('featuredItems'));
    }

    public function about()
    {
        return view('pages.about');
    }
}