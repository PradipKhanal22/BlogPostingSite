<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // In a real app, you would send an email or store the message
        // For now, we'll just redirect back with success

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
