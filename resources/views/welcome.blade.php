<x-app-layout>
    <!-- Hero Section -->
    <section class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-20">
                <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                    <div class="sm:text-center lg:text-left">
                        <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                            <span class="block xl:inline">Share your ideas with the</span>
                            <span class="block text-indigo-600 xl:inline">global developer community</span>
                        </h1>
                        <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                            A modern, professional platform for developers and tech enthusiasts to publish, read, and connect. Join over <span class="font-bold text-indigo-600">{{ $writerCount }}</span> active writers today.
                        </p>
                        <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                            <div class="rounded-md shadow">
                                <a href="#latest-posts" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg transition transform hover:-translate-y-1">
                                    Start Reading
                                </a>
                            </div>
                            <div class="mt-3 sm:mt-0 sm:ml-3">
                                <a href="{{ route('posts.create') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 md:py-4 md:text-lg transition transform hover:-translate-y-1">
                                    Write a Blog
                                </a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
            <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=2850&q=80" alt="Tech workspace">
            <div class="absolute inset-0 bg-gradient-to-r from-white to-transparent lg:from-white lg:via-white/50 lg:to-transparent"></div>
        </div>
    </section>

    <!-- Trending Categories Section -->
    <section class="py-12 bg-gray-50 border-t border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">Trending Categories</h2>
                <p class="mt-2 text-gray-500">Explore the most discussed topics</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach ($popularCategories as $category)
                <a href="{{ route('categories.show', $category) }}" class="flex flex-col items-center p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition border border-gray-100 hover:border-indigo-300 group">
                    <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center mb-3 group-hover:bg-indigo-600 transition">
                        <span class="text-indigo-600 group-hover:text-white font-bold text-lg">#</span>
                    </div>
                    <h3 class="text-gray-900 font-semibold">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $category->posts_count }} posts</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <div class="container mx-auto px-4 py-16 max-w-7xl">
        <!-- Featured Posts -->
        @if(isset($featuredPosts) && $featuredPosts->count() > 0)
        <section class="mb-20">
            <div class="flex items-center justify-between mb-8 border-b pb-4">
                <h2 class="text-3xl font-extrabold text-gray-900 relative">
                    Featured Posts
                    <span class="absolute bottom-0 left-0 w-1/3 h-1 bg-indigo-600 rounded"></span>
                </h2>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                @foreach ($featuredPosts->take(2) as $post)
                    <article class="relative flex flex-col bg-white rounded-2xl shadow-lg hover:shadow-xl transition duration-300 overflow-hidden border border-gray-100 group">
                        <div class="relative h-64 overflow-hidden">
                            <a href="{{ route('posts.show', $post) }}">
                                <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $post->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                            </a>
                            <div class="absolute top-4 left-4">
                                <a href="{{ route('categories.show', $post->category) }}" class="px-3 py-1 bg-indigo-600 text-white text-xs font-bold rounded-full shadow-sm">{{ $post->category->name }}</a>
                            </div>
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <h3 class="text-2xl font-bold text-gray-900 mb-3 hover:text-indigo-600 transition">
                                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-600 mb-6 flex-grow">{{ Str::limit($post->excerpt, 120) }}</p>
                            <div class="flex items-center justify-between mt-auto pt-6 border-t border-gray-100">
                                <div class="flex items-center">
                                    <img src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&color=4F46E5&background=EEF2FF' }}" alt="{{ $post->user->name }}" class="w-10 h-10 rounded-full mr-3 border border-gray-200">
                                    <div class="text-sm">
                                        <p class="text-gray-900 font-semibold">{{ $post->user->name }}</p>
                                        <p class="text-gray-500">{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Unknown' }} &middot; {{ ceil(str_word_count(strip_tags($post->content)) / 200) }} min read</p>
                                    </div>
                                </div>
                                <div class="text-gray-400 text-sm flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    {{ number_format($post->views) }}
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

        <div class="flex flex-col lg:flex-row gap-12" id="latest-posts">
            <!-- Latest Posts -->
            <div class="w-full lg:w-2/3">
                <div class="flex items-center justify-between mb-8 border-b pb-4">
                    <h2 class="text-3xl font-extrabold text-gray-900 relative">
                        Latest Posts
                        <span class="absolute bottom-0 left-0 w-1/3 h-1 bg-purple-600 rounded"></span>
                    </h2>
                    <a href="{{ route('posts.index') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1">
                        View All <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach ($latestPosts ?? [] as $post)
                        <x-blog-card :post="$post" />
                    @endforeach
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="w-full lg:w-1/3 space-y-10">
                
                <!-- About Widget -->
                <div class="bg-indigo-50 rounded-2xl p-8 text-center border border-indigo-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">About {{ config('app.name', 'BlogSite') }}</h3>
                    <p class="text-gray-600 mb-6">A community of thinkers and creators, sharing knowledge, tutorials, and insights. Join us to elevate your skills.</p>
                    <a href="{{ route('about') }}" class="inline-block px-6 py-2 bg-indigo-600 text-white font-semibold rounded-full hover:bg-indigo-700 transition">Learn More</a>
                </div>

                <!-- Newsletter Widget -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100" x-data="{ 
                    subscribed: false, 
                    email: '', 
                    loading: false,
                    error: '',
                    async subscribe() {
                        this.loading = true;
                        this.error = '';
                        try {
                            const response = await fetch('{{ route('newsletter.store') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ email: this.email })
                            });
                            const data = await response.json();
                            if (response.ok) {
                                this.subscribed = true;
                            } else {
                                this.error = data.message || 'Something went wrong.';
                            }
                        } catch (e) {
                            this.error = 'Failed to subscribe. Please try again.';
                        } finally {
                            this.loading = false;
                        }
                    }
                }">
                    <div x-show="!subscribed">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Subscribe to our Newsletter</h3>
                        <p class="text-gray-500 mb-6 text-sm">Get the latest posts delivered right to your inbox. No spam.</p>
                        <form @submit.prevent="subscribe">
                            <div class="flex flex-col gap-3">
                                <input type="email" x-model="email" placeholder="Your email address" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-600 focus:border-transparent outline-none transition" required>
                                <button type="submit" :disabled="loading" class="w-full px-4 py-3 bg-gray-900 text-white font-bold rounded-lg hover:bg-gray-800 transition disabled:opacity-50">
                                    <span x-show="!loading">Subscribe</span>
                                    <span x-show="loading" x-cloak>Processing...</span>
                                </button>
                            </div>
                            <p x-show="error" x-text="error" x-cloak class="mt-2 text-xs text-red-500"></p>
                        </form>
                    </div>
                    <div x-show="subscribed" x-cloak class="text-center py-4">
                        <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">You're subscribed!</h3>
                        <p class="text-gray-500 text-sm">Thanks for joining our community.</p>
                    </div>
                </div>

            </aside>
        </div>
    </div>
</x-app-layout>
