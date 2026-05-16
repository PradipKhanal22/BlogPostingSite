<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Banner;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPosts = Post::where('status', 'published')->orderBy('views', 'desc')->take(3)->get();
        $latestPosts = Post::where('status', 'published')->latest()->take(9)->get();
        $popularCategories = Category::withCount('posts')->orderBy('posts_count', 'desc')->take(5)->get();
        $writerCount = User::count();
        $banners = Banner::active()->ordered()->take(3)->get();

        return view('welcome', compact('featuredPosts', 'latestPosts', 'popularCategories', 'writerCount', 'banners'));
    }

    public function about()
    {
        $stats = [
            'readers' => Post::sum('views'),
            'writers' => User::count(),
            'categories' => Category::count(),
            'posts' => Post::where('status', 'published')->count(),
        ];

        $admins = User::where('role', 'admin')->get();

        return view('about', compact('stats', 'admins'));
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
