@props(['post'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
    <a href="{{ route('posts.show', $post) }}">
        <img class="w-full h-48 object-cover" src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://via.placeholder.com/640x480.png/003366?text=Post+Image' }}" alt="{{ $post->title }}">
    </a>
    <div class="p-6">
        <div class="flex items-center mb-2">
            <a href="{{ route('categories.show', $post->category) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">{{ $post->category->name }}</a>
        </div>
        <h2 class="text-2xl font-bold mb-2">
            <a href="{{ route('posts.show', $post) }}" class="hover:text-indigo-800">{{ $post->title }}</a>
        </h2>
        <p class="text-gray-700 mb-4">{{ $post->excerpt }}</p>
        <div class="flex items-center">
            <img class="w-10 h-10 rounded-full mr-4" src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://via.placeholder.com/150' }}" alt="{{ $post->user->name }}">
            <div class="text-sm">
                <p class="text-gray-900 font-semibold">{{ $post->user->name }}</p>
                <p class="text-gray-600">{{ $post->published_at->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
</div>
