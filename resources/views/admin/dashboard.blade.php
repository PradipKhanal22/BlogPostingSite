<x-app-layout>
    <div class="flex min-h-screen bg-gray-50">
        <!-- Sidebar Placeholder (Assumes x-admin.sidebar is styled nicely) -->
        <x-admin.sidebar />

        <main class="flex-1 p-8 lg:p-12">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900">Admin Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-500">Platform overview and management.</p>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Post
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Total Users</h3>
                    <p class="text-3xl font-extrabold text-indigo-600">{{ number_format($stats['users']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Total Posts</h3>
                    <p class="text-3xl font-extrabold text-purple-600">{{ number_format($stats['posts']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Total Views</h3>
                    <p class="text-3xl font-extrabold text-blue-600">{{ number_format($stats['views']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Comments</h3>
                    <p class="text-3xl font-extrabold text-green-600">{{ number_format($stats['comments']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Categories</h3>
                    <p class="text-3xl font-extrabold text-orange-600">{{ number_format($stats['categories']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Tags</h3>
                    <p class="text-3xl font-extrabold text-pink-600">{{ number_format($stats['tags']) }}</p>
                </div>
            </div>

            <!-- Charts / Analytics Placeholder -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-10">
                <div class="flex items-center justify-between mb-6 border-b pb-4">
                    <h2 class="text-xl font-bold text-gray-900">Traffic Analytics</h2>
                </div>
                <div class="h-64 bg-gray-50 rounded-xl border border-gray-100 flex items-center justify-center text-gray-400 border-dashed">
                    <div class="text-center">
                        <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p>Detailed traffic charts will be available in the next update.</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Posts Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900">Recent Posts</h3>
                        <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">View All</a>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @forelse ($recentPosts as $post)
                            <li class="p-6 hover:bg-gray-50 transition flex justify-between items-start gap-4">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="font-semibold text-gray-900 hover:text-indigo-600 transition block mb-1">{{ Str::limit($post->title, 50) }}</a>
                                    <p class="text-sm text-gray-500 flex items-center gap-2">
                                        <img src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name) }}" alt="{{ $post->user->name }}" class="w-5 h-5 rounded-full object-cover">
                                        {{ $post->user->name }}
                                        <span class="text-gray-300">&bull;</span>
                                        {{ $post->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="shrink-0 flex items-center gap-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                </div>
                            </li>
                        @empty
                            <li class="p-6 text-center text-gray-500">No recent posts found.</li>
                        @endforelse
                    </ul>
                </div>

                <!-- Recent Comments List -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900">Recent Comments</h3>
                        <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Manage Comments</a>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @forelse ($recentComments as $comment)
                            <li class="p-6 hover:bg-gray-50 transition">
                                <div class="flex items-start gap-3">
                                    <img src="{{ $comment->user->profile_image ? asset('storage/' . $comment->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($comment->user->name) }}" alt="{{ $comment->user->name }}" class="w-8 h-8 rounded-full object-cover mt-1">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $comment->user->name }}
                                            <span class="text-gray-500 font-normal ml-1">commented on</span>
                                            <a href="{{ route('posts.show', $comment->post) }}" class="text-indigo-600 hover:underline">{{ Str::limit($comment->post->title, 25) }}</a>
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1 italic">"{{ Str::limit($comment->body, 80) }}"</p>
                                        <p class="text-xs text-gray-400 mt-2">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="shrink-0 pl-2">
                                        <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Delete this comment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="p-6 text-center text-gray-500">No recent comments found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
