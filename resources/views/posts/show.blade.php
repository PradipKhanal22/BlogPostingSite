<x-app-layout>
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto">
            <img class="w-full h-auto object-cover rounded-lg mb-8 shadow-lg" src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $post->title }}">

            <h1 class="text-4xl font-bold mb-4">{{ $post->title }}</h1>

            <div class="flex items-center text-sm text-gray-600 mb-8">
                <img class="w-10 h-10 rounded-full mr-4 border border-indigo-100" src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&color=4F46E5&background=EEF2FF' }}" alt="{{ $post->user->name }}">
                <div>
                    <p class="font-semibold">{{ $post->user->name }}</p>
                    <p>{{ $post->published_at->format('M d, Y') }}</p>
                </div>
                <span class="mx-4">|</span>
                <a href="{{ route('categories.show', $post->category) }}" class="font-semibold text-indigo-600 hover:text-indigo-800">{{ $post->category->name }}</a>
                <span class="mx-4">|</span>
                <span>{{ $post->views }} views</span>
            </div>

            <div class="prose max-w-none mb-8">
                {!! $post->content !!}
            </div>

            <div class="mb-8">
                @foreach ($post->tags as $tag)
                    <a href="{{ route('tags.show', $tag) }}" class="bg-gray-200 text-gray-800 text-sm font-semibold px-4 py-2 rounded-full hover:bg-gray-300">{{ $tag->name }}</a>
                @endforeach
            </div>

            <hr class="my-8">

            <!-- Related Posts -->
            <div>
                <h2 class="text-2xl font-bold mb-4">Related Posts</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($relatedPosts as $relatedPost)
                        <x-blog-card :post="$relatedPost" />
                    @endforeach
                </div>
            </div>

            <hr class="my-8">

            <!-- Comments Section -->
            <div>
                <h2 class="text-2xl font-bold mb-4">Comments ({{ $post->comments->count() }})</h2>

                @auth
                    <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-8">
                        @csrf
                        <div class="mb-4">
                            <label for="body" class="sr-only">Comment</label>
                            <textarea name="body" id="body" rows="4" class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Write a comment..."></textarea>
                            @error('body')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Post Comment</button>
                    </form>
                @else
                    <p class="mb-8"><a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Log in</a> to post a comment.</p>
                @endauth

                <div class="space-y-6">
                    @forelse ($post->comments->sortByDesc('created_at') as $comment)
                        <div class="flex space-x-4">
                            <img class="w-10 h-10 rounded-full shadow-sm" src="{{ $comment->user->profile_image ? asset('storage/' . $comment->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($comment->user->name).'&color=4F46E5&background=EEF2FF' }}" alt="{{ $comment->user->name }}">
                            <div class="flex-1">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <span class="font-semibold">{{ $comment->user->name }}</span>
                                        <span class="text-sm text-gray-500 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    @can('delete', $comment)
                                        <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" @click="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="text-red-500 hover:text-red-700 text-sm">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                                <p class="mt-2">{{ $comment->body }}</p>
                            </div>
                        </div>
                    @empty
                        <p>No comments yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
