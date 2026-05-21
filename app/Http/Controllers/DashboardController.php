<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;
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

        // Chart Data: Post Status Distribution
        $postStatusData = [
            ['label' => 'Published', 'count' => $user->posts()->where('status', 'published')->count()],
            ['label' => 'Draft', 'count' => $user->posts()->where('status', 'draft')->count()],
        ];

        // Chart Data: Category Breakdown (User's posts)
        $userCategoryData = $user->posts()
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->selectRaw('categories.name as name, COUNT(*) as count')
            ->groupBy('categories.name')
            ->get();

        // Chart Data: Comment Activity (Last 7 days on user's posts)
        $userCommentActivity = Comment::whereIn('post_id', $user->posts()->pluck('id'))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get()
            ->reverse()
            ->values();

        // Notifications (unread)
        $unreadNotifications = $user->unreadNotifications()->orderBy('created_at', 'desc')->take(10)->get();
        $unreadCount = $user->unreadNotifications()->count();

        // Followers & Following (recent)
        $recentFollowers = $user->followers()->latest()->take(12)->get();
        $recentFollowing = $user->following()->latest()->take(12)->get();

        return view('dashboard', compact(
            'user', 
            'posts', 
            'totalPosts', 
            'publishedPosts', 
            'draftPosts', 
            'totalViews', 
            'totalComments',
            'postPerformance',
            'postStatusData',
            'userCategoryData',
            'userCommentActivity'
            ,'unreadNotifications','unreadCount','recentFollowers','recentFollowing'
        ));
    }
}
