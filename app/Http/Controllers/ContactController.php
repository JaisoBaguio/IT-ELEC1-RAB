<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:1000'
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('contact')
            ->with(
                'success',
                'Your message has been sent successfully!'
            );
    }
}