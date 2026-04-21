<x-app-layout>
    @php
        $title = $post->title;
        $metaDescription = $post->excerpt;
        $metaImage = $post->featured_image ? asset('storage/' . $post->featured_image) : null;
    @endphp
    <div x-data="{ 
        percent: 0,
        updateProgress() {
            const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
            this.percent = (window.scrollY / scrollHeight) * 100;
        }
    }" @scroll.window="updateProgress()">
        <!-- Progress Bar -->
        <div class="fixed top-0 left-0 w-full h-1 z-[60]">
            <div class="h-full bg-indigo-600 transition-all duration-150" :style="`width: ${percent}%` shadow-lg"></div>
        </div>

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
                <span class="mx-4">|</span>
                <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ $post->reading_time }}
                </span>
            </div>

            <div class="prose max-w-none mb-8">
                {!! $post->content !!}
            </div>

            <div class="mb-8 flex flex-wrap gap-2">
                @foreach ($post->tags as $tag)
                    <a href="{{ route('tags.show', $tag) }}" class="bg-gray-100 text-gray-700 text-xs font-bold px-3 py-1.5 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition">{{ $tag->name }}</a>
                @endforeach
            </div>

            <!-- Social Share -->
            <div class="bg-gray-50 rounded-2xl p-6 mb-12 border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="text-gray-900 font-bold">Share this story</div>
                <div class="flex gap-4">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->url()) }}" target="_blank" class="w-11 h-11 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-600 hover:text-indigo-600 hover:border-indigo-600 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.045 4.126H5.078z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="w-11 h-11 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-600 hover:text-indigo-600 hover:border-indigo-600 transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" class="w-11 h-11 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-600 hover:text-indigo-600 hover:border-indigo-600 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.454C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/></svg>
                    </a>
                </div>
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
