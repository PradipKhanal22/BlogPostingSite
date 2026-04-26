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
                    <p>{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</p>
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
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" class="w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:border-indigo-600 dark:hover:border-indigo-600 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.454C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/></svg>
                    </a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' ' . request()->url()) }}" target="_blank" class="w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-green-500 dark:hover:text-green-400 hover:border-green-500 dark:hover:border-green-500 transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.414 0 .018 5.393 0 12.029c0 2.119.554 4.188 1.611 6.019L0 24l6.135-1.61a11.771 11.771 0 005.911 1.586h.005c6.632 0 12.032-5.391 12.036-12.028a11.8 11.8 0 00-3.417-8.467z"/></svg>
                    </a>
                    <a href="https://t.me/share/url?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" target="_blank" class="w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-blue-400 dark:hover:text-blue-300 hover:border-blue-400 dark:hover:border-blue-300 transition-all shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M11.944 0C5.356 0 0 5.356 0 11.944s5.356 11.944 11.944 11.944 11.944-5.356 11.944-11.944S18.533 0 11.944 0zm5.727 8.163l-1.916 9.043c-.145.64-.519.796-1.055.494l-2.921-2.153-1.408 1.356c-.156.156-.287.287-.588.287l.21-2.969 5.404-4.88c.235-.21-.052-.326-.363-.119l-6.68 4.205-2.876-.899c-.625-.195-.638-.625.13-.925l11.233-4.329c.52-.195.975.117.829.919z"/></svg>
                    </a>
                    <div x-data="{ 
                        copied: false,
                        copy() {
                            navigator.clipboard.writeText('{{ request()->url() }}');
                            this.copied = true;
                            setTimeout(() => this.copied = false, 2000);
                        }
                    }" class="relative">
                        <button @click="copy()" class="w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl flex items-center justify-center text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 hover:border-indigo-600 dark:hover:border-indigo-600 transition-all shadow-sm">
                            <svg x-show="!copied" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                            <svg x-show="copied" class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                        <span x-show="copied" x-transition class="absolute -top-10 left-1/2 -translate-x-1/2 px-2 py-1 bg-gray-900 text-white text-xs rounded shadow-lg whitespace-nowrap">Link Copied!</span>
                    </div>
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
