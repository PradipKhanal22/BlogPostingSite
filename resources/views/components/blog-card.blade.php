@props(['post'])

<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all duration-300 border border-transparent dark:border-gray-700">
    <a href="{{ route('posts.show', $post) }}">
        <img class="w-full h-48 object-cover" src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $post->title }}">
    </a>
    <div class="p-6">
        <div class="flex items-center mb-2">
            <a href="{{ route('categories.show', $post->category) }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">{{ $post->category->name }}</a>
        </div>
        <h2 class="text-2xl font-bold mb-2">
            <a href="{{ route('posts.show', $post) }}" class="text-gray-900 dark:text-white hover:text-indigo-800 transition-colors">{{ $post->title }}</a>
        </h2>
        <p class="text-gray-700 dark:text-gray-400 mb-4 line-clamp-3">{{ $post->excerpt }}</p>
        <div class="flex items-center">
            <a href="{{ route('users.show', $post->user) }}" class="shrink-0 mr-4">
                <img class="w-10 h-10 rounded-full object-cover ring-2 ring-transparent hover:ring-indigo-200 transition" src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&color=4F46E5&background=EEF2FF' }}" alt="{{ $post->user->name }}">
            </a>
            <div class="text-sm">
                <a href="{{ route('users.show', $post->user) }}" class="text-gray-900 dark:text-white font-semibold hover:text-indigo-600 transition">{{ $post->user->name }}</a>
                <div class="flex items-center text-gray-500 gap-3">
                    <span>{{ $post->published_at->format('M d, Y') }}</span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        {{ $post->views }}
                    </span>
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $post->reading_time }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
