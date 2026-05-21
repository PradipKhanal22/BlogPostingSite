<x-app-layout>
    <x-banner-popup :banners="$banners" />

    <!-- Hero Section - Premium Professional Design -->
    <section class="relative min-h-[90vh] flex items-center overflow-hidden bg-gradient-to-b from-white to-gray-50">
        <!-- Subtle Background Pattern -->
        <div class="absolute inset-0 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:32px_32px] opacity-40"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-24">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">
                <!-- Left Content -->
                <div class="relative z-10 lg:pr-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white border border-gray-200 rounded-full shadow-sm mb-6">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600"></span>
                        </span>
                        <span class="text-xs font-medium text-gray-700">Join 12,000+ developers</span>
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight text-gray-900 leading-tight">
                        Share your ideas with the
                        <span class="text-indigo-700">global developer community</span>
                    </h1>

                    <p class="mt-6 text-lg text-gray-600 max-w-lg leading-relaxed">
                        A professional space for developers and tech creators to publish insightful articles, tutorials, and thoughts.
                        Connect, learn, and grow with <span class="font-semibold text-indigo-700">{{ $writerCount ?? 'thousands' }}</span> active writers.
                    </p>

                    <div class="mt-10 flex flex-col sm:flex-row gap-4">
                        <a href="#latest-posts"
                           class="group inline-flex items-center justify-center px-6 py-3 bg-indigo-700 hover:bg-indigo-800 text-white font-medium rounded-lg transition-colors shadow-sm">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Start Reading
                        </a>

                        <a href="{{ route('posts.create') }}"
                           class="inline-flex items-center justify-center px-6 py-3 bg-white border border-gray-300 hover:border-indigo-400 text-gray-700 hover:text-indigo-700 font-medium rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Write a Post
                        </a>
                    </div>

                    <div class="mt-12 flex items-center gap-6 text-sm">
                        <div class="flex -space-x-2">
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-indigo-100 flex items-center justify-center text-indigo-700 text-xs font-medium">JD</div>
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-emerald-100 flex items-center justify-center text-emerald-700 text-xs font-medium">MK</div>
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-rose-100 flex items-center justify-center text-rose-700 text-xs font-medium">SR</div>
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-amber-100 flex items-center justify-center text-amber-700 text-xs font-medium">+2</div>
                        </div>
                        <p class="text-gray-500">
                            Trusted by developers at<br>
                            <span class="font-medium text-gray-700">Google, Meta, Vercel, GitHub</span>
                        </p>
                    </div>
                </div>

                <!-- Right Visual - Static Professional Image -->
                <div class="relative lg:h-[560px] flex items-center justify-center">
                    <div class="relative w-full max-w-lg lg:max-w-none rounded-2xl overflow-hidden shadow-xl">
                        <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=2850&q=80"
                             alt="Modern tech workspace with developers"
                             class="w-full h-auto object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                    </div>

                    <!-- Static badge overlays -->
                    <div class="absolute -top-4 -right-4 bg-white rounded-xl shadow-md px-4 py-3 flex items-center gap-3 border border-gray-100">
                        <div class="text-2xl">🚀</div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm">Trending Today</p>
                            <p class="text-xs text-indigo-700">AI Agents • Web3 • Next.js</p>
                        </div>
                    </div>

                    <div class="absolute -bottom-4 -left-4 bg-white rounded-xl shadow-md px-4 py-3 flex items-center gap-3 border border-gray-100">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <span class="text-sm">👥</span>
                        </div>
                        <div class="text-sm">
                            <p class="font-semibold text-gray-800">Live Discussions</p>
                            <p class="text-gray-500 text-xs">248 developers online</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2">
            <a href="#trending-categories" class="flex flex-col items-center gap-1 text-gray-400 hover:text-indigo-600 transition-colors">
                <span class="text-xs font-medium uppercase tracking-wider">Scroll</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m7-7v14" />
                </svg>
            </a>
        </div>
    </section>

    <!-- Trending Categories -->
    <section id="trending-categories" class="py-16 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
                <div>
                    <div class="inline-flex items-center gap-2 px-2 py-1 bg-indigo-50 rounded-full mb-3">
                        <span class="text-indigo-700 text-xs font-semibold uppercase tracking-wide">Trending</span>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-gray-900">Popular Categories</h2>
                    <p class="mt-2 text-gray-500">Discover what the community is talking about right now</p>
                </div>
                <a href="{{ route('categories.index') }}" class="mt-4 md:mt-0 text-indigo-700 hover:text-indigo-800 font-medium text-sm flex items-center gap-1">
                    Browse all categories
                    <span>→</span>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5">
                @foreach ($popularCategories ?? [] as $category)
                <a href="{{ route('categories.show', $category) }}"
                   class="group bg-white border border-gray-200 hover:border-indigo-300 rounded-xl p-5 transition-all hover:shadow-md flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-lg bg-indigo-50 flex items-center justify-center mb-3 group-hover:bg-indigo-100 transition-colors">
                        <span class="text-xl text-indigo-700 font-bold">#</span>
                    </div>
                    <h3 class="font-semibold text-gray-800 group-hover:text-indigo-700 transition-colors">{{ $category->name }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $category->posts_count ?? 0 }} posts</p>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Posts Section -->
    @if(isset($featuredPosts) && $featuredPosts->count() > 0)
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 px-2 py-1 bg-indigo-50 rounded-full mb-3">
                    <svg class="w-3 h-3 text-indigo-700" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-indigo-700 text-xs font-semibold uppercase tracking-wide">Editor's Picks</span>
                </div>
                <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-gray-900">Featured Stories</h2>
                <p class="mt-2 text-gray-500">Hand-picked articles you don't want to miss</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8">
                @foreach ($featuredPosts->take(2) as $post)
                    <article class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                        <div class="relative h-64 overflow-hidden bg-gray-100">
                            <a href="{{ route('posts.show', $post) }}">
                                <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80' }}"
                                     alt="{{ $post->title }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            </a>
                            <div class="absolute top-3 left-3">
                                <a href="{{ route('categories.show', $post->category) }}"
                                   class="px-3 py-1 bg-white/90 backdrop-blur-sm text-xs font-medium text-indigo-700 rounded-md shadow-sm">
                                    {{ $post->category->name }}
                                </a>
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold leading-tight text-gray-900 group-hover:text-indigo-700 transition-colors">
                                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-3 text-gray-600 text-sm line-clamp-2">{{ Str::limit($post->excerpt ?? strip_tags($post->content), 130) }}</p>

                            <div class="mt-5 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&background=4F46E5&color=fff&size=32' }}"
                                         alt="{{ $post->user->name }}"
                                         class="w-8 h-8 rounded-lg object-cover">
                                    <div>
                                        <p class="font-medium text-gray-800 text-xs">{{ $post->user->name }}</p>
                                        <div class="flex items-center gap-1 text-gray-400 text-xs">
                                            <span>{{ $post->published_at?->format('M j, Y') }}</span>
                                            <span>•</span>
                                            <span>{{ ceil(str_word_count(strip_tags($post->content ?? '')) / 200) }} min read</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1 text-gray-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="text-xs">{{ number_format($post->views ?? 0) }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Latest Posts + Sidebar -->
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16" id="latest-posts">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Feed -->
            <div class="flex-1 lg:w-2/3">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl lg:text-3xl font-bold tracking-tight text-gray-900">Latest Posts</h2>
                        <p class="text-gray-500 text-sm mt-1">Fresh content from the community</p>
                    </div>
                    <a href="{{ route('posts.index') }}"
                       class="hidden sm:flex items-center gap-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium text-sm rounded-lg transition-colors">
                        View all
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    @foreach ($latestPosts ?? [] as $post)
                        <x-blog-card :post="$post" />
                    @endforeach
                </div>

                <!-- Mobile View All Button -->
                <div class="mt-8 text-center sm:hidden">
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 px-5 py-2 bg-indigo-700 text-white font-medium text-sm rounded-lg hover:bg-indigo-800 transition">
                        View all posts
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="lg:w-1/3 space-y-6">
                <!-- About Card -->
                <div class="bg-gradient-to-br from-indigo-700 to-indigo-800 rounded-xl p-6 text-white">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-2">{{ config('app.name', 'BlogSite') }}</h3>
                    <p class="text-indigo-100 text-sm leading-relaxed">
                        A vibrant community of developers, engineers, and tech enthusiasts sharing deep insights, tutorials, and career stories.
                    </p>
                    <a href="{{ route('about') }}" class="mt-5 inline-flex items-center gap-1 px-4 py-2 bg-white/20 hover:bg-white/30 text-white font-medium text-sm rounded-lg transition-colors">
                        Learn more
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                <!-- Newsletter -->
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm"
                     x-data="newsletter()"
                     x-init="initNewsletter()"
                     x-cloak>
                    <template x-if="!subscribed">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">Stay in the loop</h3>
                                    <p class="text-xs text-gray-500">No spam, just great content</p>
                                </div>
                            </div>
                            <p class="text-gray-600 text-xs mb-5">Weekly digest of the best developer articles. Unsubscribe anytime.</p>

                            <form @submit.prevent="subscribe" class="space-y-3">
                                <input type="email"
                                       x-model="email"
                                       placeholder="you@example.com"
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:border-indigo-400 focus:ring-1 focus:ring-indigo-200 outline-none transition text-sm"
                                       required>
                                <button type="submit"
                                        :disabled="loading"
                                        class="w-full py-2 bg-indigo-700 hover:bg-indigo-800 text-white font-medium text-sm rounded-lg transition-colors disabled:opacity-70 disabled:cursor-not-allowed">
                                    <span x-show="!loading">Subscribe Free →</span>
                                    <span x-show="loading" class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-3.5 w-3.5" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Subscribing...
                                    </span>
                                </button>
                                <p x-show="error" x-text="error" class="text-red-500 text-xs"></p>
                            </form>
                            <p class="text-xs text-gray-400 mt-4 text-center">Join 5,000+ subscribers</p>
                        </div>
                    </template>

                    <template x-if="subscribed">
                        <div class="text-center py-4">
                            <div class="mx-auto w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mb-3">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">You're in! 🎉</h4>
                            <p class="text-gray-500 text-sm mt-1">Check your inbox for the confirmation email.</p>
                        </div>
                    </template>
                </div>

                <!-- Popular Tags -->
                @if(isset($popularTags) && $popularTags->count() > 0)
                <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2 text-sm">
                        <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Popular Tags
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($popularTags as $tag)
                            <a href="{{ route('tags.show', $tag) }}"
                               class="px-2.5 py-1 bg-gray-100 hover:bg-indigo-50 text-gray-600 hover:text-indigo-700 text-xs rounded-md transition-colors">
                                {{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </aside>
        </div>
    </div>

    <style>
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Alpine.js cloak */
        [x-cloak] {
            display: none !important;
        }

        /* Line clamp utilities */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    <script>
        function newsletter() {
            return {
                subscribed: false,
                email: '',
                loading: false,
                error: '',
                initNewsletter() {
                    if (localStorage.getItem('newsletter_subscribed') === 'true') {
                        this.subscribed = true;
                    }
                },
                async subscribe() {
                    if (!this.email) return;

                    this.loading = true;
                    this.error = '';

                    try {
                        await new Promise(resolve => setTimeout(resolve, 800));

                        this.subscribed = true;
                        localStorage.setItem('newsletter_subscribed', 'true');
                        this.email = '';
                    } catch (e) {
                        this.error = 'Subscription failed. Please try again.';
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</x-app-layout>
