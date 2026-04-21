<x-app-layout>
    <div class="flex">
        <x-admin.sidebar />

        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-700">Total Posts</h3>
                    <p class="text-3xl font-bold">{{ $stats['posts'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-700">Total Categories</h3>
                    <p class="text-3xl font-bold">{{ $stats['categories'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-700">Total Tags</h3>
                    <p class="text-3xl font-bold">{{ $stats['tags'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-700">Total Users</h3>
                    <p class="text-3xl font-bold">{{ $stats['users'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold text-gray-700">Total Comments</h3>
                    <p class="text-3xl font-bold">{{ $stats['comments'] }}</p>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Posts -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold mb-4">Recent Posts</h3>
                    <ul class="space-y-4">
                        @forelse ($recentPosts as $post)
                            <li class="flex justify-between items-center">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="font-semibold hover:underline">{{ Str::limit($post->title, 40) }}</a>
                                    <p class="text-sm text-gray-600">by {{ $post->user->name }}</p>
                                </div>
                                <a href="{{ route('posts.edit', $post) }}" class="text-indigo-600 hover:underline">Edit</a>
                            </li>
                        @empty
                            <p>No recent posts.</p>
                        @endforelse
                    </ul>
                </div>

                <!-- Recent Comments -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-lg font-semibold mb-4">Recent Comments</h3>
                    <ul class="space-y-4">
                        @forelse ($recentComments as $comment)
                            <li class="flex justify-between items-center">
                                <div>
                                    <p class="text-gray-800">{{ Str::limit($comment->body, 50) }}</p>
                                    <p class="text-sm text-gray-600">by {{ $comment->user->name }} on <a href="{{ route('posts.show', $comment->post) }}" class="hover:underline">{{ Str::limit($comment->post->title, 20) }}</a></p>
                                </div>
                                <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </li>
                        @empty
                            <p>No recent comments.</p>
                        @endforelse
                    </ul>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
