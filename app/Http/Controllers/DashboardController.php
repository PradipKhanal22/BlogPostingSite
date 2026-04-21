<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Redirect to admin dashboard if role is admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $posts = $user->posts()->with('category')->latest()->get();
        
        $totalPosts = $posts->count();
        $publishedPosts = $posts->where('status', 'published')->count();
        $draftPosts = $posts->where('status', 'draft')->count();
        $totalViews = $posts->sum('views');
        $totalComments = $user->posts()->withCount('comments')->get()->sum('comments_count');

        // Chart Data: Top 5 Posts by Views
        $postPerformance = $user->posts()
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(5)
            ->get(['title', 'views']);

        return view('dashboard', compact(
            'user', 
            'posts', 
            'totalPosts', 
            'publishedPosts', 
            'draftPosts', 
            'totalViews', 
            'totalComments',
            'postPerformance'
        ));
    }
}
