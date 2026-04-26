<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        $contact = Contact::create($data);

        // Notify all admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NewContactMessage($contact));

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}
