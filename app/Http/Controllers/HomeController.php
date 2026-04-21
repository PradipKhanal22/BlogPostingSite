<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPosts = Post::where('status', 'published')->orderBy('views', 'desc')->take(3)->get();
        $latestPosts = Post::where('status', 'published')->latest()->take(9)->get();
        $popularCategories = Category::withCount('posts')->orderBy('posts_count', 'desc')->take(5)->get();

        return view('welcome', compact('featuredPosts', 'latestPosts', 'popularCategories'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $posts = Post::where('title', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->where('status', 'published')
            ->paginate(10);

        return view('posts.search', compact('posts', 'query'));
    }
}
