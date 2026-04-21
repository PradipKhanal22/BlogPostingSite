<x-app-layout>
    <!-- Hero Section - Modern Full-Height Immersive -->
    <section class="relative bg-gradient-to-br from-slate-50 via-white to-indigo-50/50 overflow-hidden min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 pt-20 lg:pt-0">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">
                <!-- Left Content -->
                <div class="relative z-10 lg:pr-12">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-3xl shadow-sm border border-gray-100 mb-6">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                        <span class="text-xs font-semibold tracking-widest text-gray-500 uppercase">Join 12,000+ developers</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tighter text-gray-900 leading-none">
                        Share your ideas with the
                        <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-violet-600">global developer community</span>
                    </h1>

                    <p class="mt-8 text-xl text-gray-600 max-w-lg">
                        A beautiful, professional space for developers and tech creators to publish insightful articles, tutorials, and thoughts. 
                        Connect, learn, and grow with <span class="font-semibold text-indigo-600">{{ $writerCount ?? 'thousands' }}</span> active writers.
                    </p>

                    <div class="mt-10 flex flex-col sm:flex-row gap-4">
                        <a href="#latest-posts" 
                           class="group flex-1 sm:flex-none px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-lg rounded-2xl flex items-center justify-center gap-3 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl shadow-indigo-500/30">
                            Start Reading
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7" />
                            </svg>
                        </a>

                        <a href="{{ route('posts.create') }}" 
                           class="flex-1 sm:flex-none px-8 py-4 border-2 border-indigo-200 hover:border-indigo-300 bg-white text-indigo-700 font-semibold text-lg rounded-2xl flex items-center justify-center transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                            Write a Post
                        </a>
                    </div>

                    <div class="mt-12 flex items-center gap-8 text-sm text-gray-500">
                        <div class="flex -space-x-4">
                            <!-- You can replace with actual avatars if available -->
                            <div class="w-8 h-8 rounded-2xl border-2 border-white overflow-hidden bg-gray-200"></div>
                            <div class="w-8 h-8 rounded-2xl border-2 border-white overflow-hidden bg-gray-300"></div>
                            <div class="w-8 h-8 rounded-2xl border-2 border-white overflow-hidden bg-gray-400"></div>
                        </div>
                        <p class="leading-tight">Trusted by developers at<br> <span class="font-medium text-gray-700">Google • Meta • Vercel • GitHub</span></p>
                    </div>
                </div>

                <!-- Right Visual -->
                <div class="relative lg:h-[620px] flex items-center justify-center">
                    <div class="relative w-full max-w-lg lg:max-w-none">
                        <img 
                            src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=2850&q=80" 
                            alt="Modern tech workspace with developers" 
                            class="w-full rounded-3xl shadow-2xl object-cover aspect-[4/3] lg:aspect-auto lg:h-full transform transition-all duration-700 hover:scale-[1.03]">
                        
                        <!-- Floating badge overlays -->
                        <div class="absolute -top-6 -right-6 bg-white rounded-2xl shadow-xl px-6 py-4 flex items-center gap-4 border border-gray-100">
                            <div class="text-4xl">🚀</div>
                            <div>
                                <p class="font-semibold text-gray-900">Trending Today</p>
                                <p class="text-sm text-emerald-600">AI Agents • Web3 • Next.js 16</p>
                            </div>
                        </div>

                        <div class="absolute -bottom-6 -left-6 bg-white/90 backdrop-blur-md rounded-2xl shadow-xl px-5 py-3 flex items-center gap-3 border border-white">
                            <div class="flex items-center">
                                <span class="text-2xl">👥</span>
                            </div>
                            <div class="text-sm">
                                <p class="font-medium text-gray-900">Live Discussions</p>
                                <p class="text-gray-500">248 developers online</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subtle bottom fade -->
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
    </section>

    <!-- Trending Categories - Clean & Modern -->
    <section class="py-16 bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
                <div>
                    <h2 class="text-4xl font-bold tracking-tight text-gray-900">Trending Categories</h2>
                    <p class="mt-2 text-gray-500 text-lg">Discover what the community is talking about right now</p>
                </div>
                <a href="#" class="mt-4 md:mt-0 text-indigo-600 hover:text-indigo-700 font-medium flex items-center gap-2 group">
                    Browse all categories
                    <span class="transition group-hover:translate-x-1">→</span>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach ($popularCategories as $category)
                <a href="{{ route('categories.show', $category) }}" 
                   class="group bg-white border border-gray-100 hover:border-indigo-200 rounded-3xl p-8 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-violet-100 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <span class="text-3xl text-indigo-600 font-black">#</span>
                    </div>
                    <h3 class="font-semibold text-xl text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500 mt-2">{{ $category->posts_count }} posts</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-6 py-20 lg:py-24" id="latest-posts">
        <!-- Featured Posts -->
        @if(isset($featuredPosts) && $featuredPosts->count() > 0)
        <section class="mb-24">
            <div class="flex items-center justify-between mb-10">
                <h2 class="text-4xl font-bold tracking-tight text-gray-900">Featured Stories</h2>
                <div class="h-px flex-1 bg-gradient-to-r from-indigo-200 mx-8"></div>
            </div>

            <div class="grid lg:grid-cols-2 gap-10">
                @foreach ($featuredPosts->take(2) as $post)
                    <article class="group bg-white rounded-3xl overflow-hidden border border-gray-100 hover:border-transparent hover:shadow-2xl transition-all duration-500">
                        <div class="relative h-80 overflow-hidden">
                            <a href="{{ route('posts.show', $post) }}">
                                <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80' }}" 
                                     alt="{{ $post->title }}" 
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            </a>
                            <div class="absolute top-6 left-6">
                                <a href="{{ route('categories.show', $post->category) }}" 
                                   class="px-5 py-1.5 bg-white/90 backdrop-blur-md text-xs font-bold text-indigo-700 rounded-3xl shadow">
                                    {{ $post->category->name }}
                                </a>
                            </div>
                        </div>

                        <div class="p-9">
                            <h3 class="text-2xl font-bold leading-tight text-gray-900 group-hover:text-indigo-600 transition-colors line-clamp-3">
                                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-5 text-gray-600 line-clamp-3">{{ Str::limit($post->excerpt ?? strip_tags($post->content), 160) }}</p>

                            <div class="mt-8 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&color=4F46E5&background=EEF2FF' }}" 
                                         alt="{{ $post->user->name }}" 
                                         class="w-9 h-9 rounded-2xl object-cover ring-2 ring-white">
                                    <div>
                                        <p class="font-medium text-gray-900 text-sm">{{ $post->user->name }}</p>
                                        <p class="text-gray-500 text-xs">
                                            {{ $post->published_at?->format('M j, Y') }} • 
                                            {{ ceil(str_word_count(strip_tags($post->content ?? '')) / 200) }} min
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1 text-gray-400 text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>{{ number_format($post->views ?? 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Latest Posts + Sidebar -->
        <div class="flex flex-col lg:flex-row gap-16" id="latest-posts">
            <!-- Main Feed -->
            <div class="flex-1 lg:w-2/3">
                <div class="flex items-center justify-between mb-10">
                    <h2 class="text-4xl font-bold tracking-tight text-gray-900">Latest Posts</h2>
                    <a href="{{ route('posts.index') }}" 
                       class="flex items-center gap-2 text-indigo-600 hover:text-indigo-700 font-medium">
                        View all posts 
                        <span class="text-xl leading-none">→</span>
                    </a>
                </div>

                <div class="grid md:grid-cols-2 gap-8">
                    @foreach ($latestPosts ?? [] as $post)
                        <x-blog-card :post="$post" />
                    @endforeach
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="lg:w-1/3 space-y-12">
                <!-- About -->
                <div class="bg-gradient-to-br from-indigo-50 to-violet-50 rounded-3xl p-10 border border-indigo-100">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">About {{ config('app.name', 'BlogSite') }}</h3>
                    <p class="text-gray-600 leading-relaxed">
                        A vibrant community of developers, engineers, and tech enthusiasts sharing deep insights, tutorials, and career stories.
                    </p>
                    <a href="{{ route('about') }}" 
                       class="mt-8 inline-flex items-center px-7 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl transition">
                        Learn more about us
                    </a>
                </div>

                <!-- Newsletter - Enhanced -->
                <div class="bg-white rounded-3xl p-9 shadow border border-gray-100" 
                     x-data="{ 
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
                                    this.error = data.message || 'Subscription failed.';
                                }
                            } catch (e) {
                                this.error = 'Network error. Please try again.';
                            } finally {
                                this.loading = false;
                            }
                        }
                    }">
                    <div x-show="!subscribed">
                        <h3 class="text-2xl font-bold text-gray-900">Stay in the loop</h3>
                        <p class="mt-3 text-gray-600 text-[15px]">Weekly digest of the best developer articles. Zero spam.</p>

                        <form @submit.prevent="subscribe" class="mt-8">
                            <div class="flex flex-col gap-3">
                                <input type="email" 
                                       x-model="email" 
                                       placeholder="you@email.com" 
                                       class="w-full px-6 py-4 rounded-2xl border border-gray-200 focus:border-indigo-300 focus:ring-0 outline-none text-base"
                                       required>
                                <button type="submit" 
                                        :disabled="loading"
                                        class="w-full py-4 bg-gray-900 hover:bg-black text-white font-semibold rounded-2xl transition disabled:opacity-70">
                                    <span x-show="!loading">Subscribe Free</span>
                                    <span x-show="loading">Subscribing...</span>
                                </button>
                            </div>
                            <p x-show="error" x-text="error" class="mt-3 text-red-500 text-sm"></p>
                        </form>
                    </div>

                    <div x-show="subscribed" x-cloak class="text-center py-8">
                        <div class="mx-auto w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center text-green-600 mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900">Thank you!</h4>
                        <p class="text-gray-600 mt-2">You're now part of the community.</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>