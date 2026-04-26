<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Models\User;
use App\Notifications\NewSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:subscribers,email',
        ], [
            'email.unique' => 'You are already subscribed to our newsletter!',
        ]);

        Subscriber::create(['email' => $request->email]);

        // Notify all admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new NewSubscriber($request->email));

        return response()->json(['message' => 'Thank you for subscribing!']);
    }
}
