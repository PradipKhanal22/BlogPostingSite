<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::where('status', 'published')->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        if ($request->input('action') === 'publish') {
            if (auth()->user()->role === 'admin') {
                $data['status'] = 'published';
                $data['published_at'] = now();
            } else {
                $data['status'] = 'pending';
            }
        }

        $post = Post::create($data);

        if (isset($data['status']) && $data['status'] === 'pending') {
            $admins = \App\Models\User::where('role', 'admin')->get();
            \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\PostPendingApproval($post));
        }

        if (isset($data['tags'])) {
            $post->tags()->sync($data['tags']);
        }

        $message = (isset($data['status']) && $data['status'] === 'pending')
            ? 'Post submitted for admin approval.'
            : 'Post created successfully.';

        // Pending posts are not yet public — redirect to dashboard so user can see the pending status
        if (isset($data['status']) && $data['status'] === 'pending') {
            return redirect()->route('dashboard')->with('success', $message);
        }

        return redirect()->route('posts.show', $post)->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // Prevent public access to non-published posts unless the owner or an admin is viewing
        if ($post->status !== 'published') {
            $user = auth()->user();
            if (!$user || ($user->id !== $post->user_id && $user->role !== 'admin')) {
                abort(404);
            }
        }

        $post->increment('views');
        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        if ($request->input('action') === 'publish' && $post->status === 'draft') {
            if (auth()->user()->role === 'admin') {
                $data['status'] = 'published';
                $data['published_at'] = now();
            } else {
                $data['status'] = 'pending';
            }
        }

        $post->update($data);

        if (isset($data['status']) && $data['status'] === 'pending') {
            $admins = \App\Models\User::where('role', 'admin')->get();
            \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\PostPendingApproval($post));
        }

        if (isset($data['tags'])) {
            $post->tags()->sync($data['tags']);
        }

        $message = (isset($data['status']) && $data['status'] === 'pending')
            ? 'Post submitted for admin approval.'
            : 'Post updated successfully.';

        // Pending posts are not yet public — redirect to dashboard so user can see the pending status
        if (isset($data['status']) && $data['status'] === 'pending') {
            return redirect()->route('dashboard')->with('success', $message);
        }

        return redirect()->route('posts.show', $post)->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}
