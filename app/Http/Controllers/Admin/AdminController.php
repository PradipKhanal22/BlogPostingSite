<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'posts' => Post::count(),
            'categories' => Category::count(),
            'tags' => Tag::count(),
            'users' => User::count(),
            'comments' => Comment::count(),
            'views' => Post::sum('views'),
        ];

        $recentPosts = Post::latest()->take(5)->get();
        $recentComments = Comment::latest()->take(5)->get();

        // Chart Data: Categories Distribution
        $categoryData = Category::withCount('posts')->get()->map(function($category) {
            return [
                'name' => $category->name,
                'count' => $category->posts_count
            ];
        });

        // Chart Data: Post Views Trend (Last 7 days)
        $viewsTrend = Post::selectRaw('DATE(created_at) as date, SUM(views) as total_views')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get()
            ->reverse()
            ->values();

        // User Growth (Last 7 days)
        $userGrowth = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get()
            ->reverse()
            ->values();

        // Post Status Distribution
        $postStatusData = [
            ['label' => 'Published', 'count' => Post::where('status', 'published')->count()],
            ['label' => 'Draft', 'count' => Post::where('status', 'draft')->count()],
        ];

        // Comment Activity (Last 7 days)
        $commentActivity = Comment::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get()
            ->reverse()
            ->values();

        return view('admin.dashboard', compact(
            'stats', 
            'recentPosts', 
            'recentComments', 
            'categoryData', 
            'viewsTrend',
            'userGrowth',
            'postStatusData',
            'commentActivity'
        ));
    }
}
