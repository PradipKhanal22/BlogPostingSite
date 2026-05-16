<x-app-layout>
    <x-banner-popup :banners="$banners" />

    <!-- Hero Section - Premium Modern Design -->
    <section class="relative min-h-screen flex items-center overflow-hidden">
        <!-- Animated Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-indigo-50/30"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#6366f1_1px,transparent_1px)] [background-size:40px_40px] opacity-20"></div>

        <!-- Animated Gradient Orbs -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-violet-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full h-full max-w-4xl bg-gradient-to-r from-indigo-200/20 to-violet-200/20 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-8 pt-20 lg:pt-0">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">
                <!-- Left Content -->
                <div class="relative z-10 lg:pr-12">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-lg border border-gray-100 mb-6 animate-fade-in-up">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-semibold tracking-wider text-gray-600 uppercase">Join 12,000+ developers</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight animate-fade-in-up animation-delay-100">
                        <span class="text-gray-900">Share your ideas with the</span>
                        <span class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 bg-clip-text text-transparent">
                            global developer community
                        </span>
                    </h1>

                    <p class="mt-8 text-xl text-gray-600 max-w-lg animate-fade-in-up animation-delay-200 leading-relaxed">
                        A beautiful, professional space for developers and tech creators to publish insightful articles, tutorials, and thoughts.
                        Connect, learn, and grow with <span class="font-semibold text-indigo-600">{{ $writerCount ?? 'thousands' }}</span> active writers.
                    </p>

                    <div class="mt-10 flex flex-col sm:flex-row gap-4 animate-fade-in-up animation-delay-300">
                        <a href="#latest-posts"
                           class="group flex-1 sm:flex-none px-8 py-4 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold text-lg rounded-2xl flex items-center justify-center gap-3 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl shadow-indigo-500/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Start Reading
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7" />
                            </svg>
                        </a>

                        <a href="{{ route('posts.create') }}"
                           class="flex-1 sm:flex-none px-8 py-4 bg-white border-2 border-indigo-200 hover:border-indigo-400 text-indigo-700 font-semibold text-lg rounded-2xl flex items-center justify-center gap-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg group">
                            <svg class="w-5 h-5 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Write a Post
                        </a>
                    </div>

                    <div class="mt-12 flex items-center gap-8 text-sm animate-fade-in-up animation-delay-400">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden bg-gradient-to-br from-indigo-400 to-purple-400 flex items-center justify-center text-white text-sm font-bold">JD</div>
                            <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden bg-gradient-to-br from-emerald-400 to-teal-400 flex items-center justify-center text-white text-sm font-bold">MK</div>
                            <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden bg-gradient-to-br from-rose-400 to-pink-400 flex items-center justify-center text-white text-sm font-bold">SR</div>
                            <div class="w-10 h-10 rounded-full border-2 border-white overflow-hidden bg-gradient-to-br from-amber-400 to-orange-400 flex items-center justify-center text-white text-sm font-bold">+2</div>
                        </div>
                        <p class="leading-tight text-gray-600">
                            Trusted by developers at<br>
                            <span class="font-semibold text-gray-800">Google • Meta • Vercel • GitHub</span>
                        </p>
                    </div>
                </div>

                <!-- Right Visual -->
                <div class="relative lg:h-[620px] flex items-center justify-center animate-fade-in-up animation-delay-200">
                    <div class="relative w-full max-w-lg lg:max-w-none group">
                        <div class="absolute inset-0 bg-gradient-to-tr from-indigo-500/20 to-purple-500/20 rounded-3xl blur-2xl group-hover:blur-3xl transition-all duration-700"></div>
                        <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=2850&q=80"
                             alt="Modern tech workspace with developers"
                             class="relative w-full rounded-3xl shadow-2xl object-cover aspect-[4/3] lg:aspect-auto lg:h-full transform transition-all duration-700 group-hover:scale-[1.02]">

                        <!-- Static badge overlays (no animations) -->
                        <div class="absolute -top-6 -right-6 bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl px-6 py-4 flex items-center gap-4 border border-gray-100">
                            <div class="text-4xl">🚀</div>
                            <div>
                                <p class="font-semibold text-gray-900">Trending Today</p>
                                <p class="text-sm text-indigo-600">AI Agents • Web3 • Next.js 16</p>
                            </div>
                        </div>

                        <div class="absolute -bottom-6 -left-6 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl px-5 py-3 flex items-center gap-3 border border-white/50">
                            <div class="flex items-center justify-center w-10 h-10 bg-green-100 rounded-xl">
                                <span class="text-xl">👥</span>
                            </div>
                            <div class="text-sm">
                                <p class="font-semibold text-gray-900">Live Discussions</p>
                                <p class="text-gray-500">248 developers online</p>
                            </div>
                        </div>

                        <div class="absolute top-1/3 -left-4 bg-indigo-500 text-white rounded-2xl shadow-xl px-4 py-2 text-sm font-semibold">
                            ⚡ +1,234 views today
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
            <a href="#trending-categories" class="flex flex-col items-center gap-2 text-gray-400 hover:text-indigo-500 transition-colors">
                <span class="text-xs font-medium uppercase tracking-wider">Scroll</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m7-7v14" />
                </svg>
            </a>
        </div>
    </section>

    <!-- Trending Categories -->
    <section id="trending-categories" class="py-20 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 rounded-full mb-4">
                        <span class="text-indigo-600 text-sm font-semibold">🔥 Trending</span>
                    </div>
                    <h2 class="text-4xl lg:text-5xl font-bold tracking-tight text-gray-900">Popular Categories</h2>
                    <p class="mt-3 text-gray-500 text-lg max-w-2xl">Discover what the community is talking about right now</p>
                </div>
                <a href="{{ route('categories.index') }}" class="mt-4 md:mt-0 text-indigo-600 hover:text-indigo-700 font-medium flex items-center gap-2 group">
                    Browse all categories
                    <span class="transition-transform group-hover:translate-x-1">→</span>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach ($popularCategories ?? [] as $category)
                <a href="{{ route('categories.show', $category) }}"
                   class="group relative bg-white border border-gray-100 hover:border-indigo-200 rounded-2xl p-6 transition-all duration-300 hover:shadow-xl hover:-translate-y-2 flex flex-col items-center text-center overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-purple-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative">
                        <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-indigo-100 to-violet-100 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <span class="text-2xl text-indigo-600 font-black">#</span>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $category->name }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ $category->posts_count ?? 0 }} posts</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Posts Section -->
    @if(isset($featuredPosts) && $featuredPosts->count() > 0)
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-100 rounded-full mb-4">
                    <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-indigo-600 text-sm font-semibold">Editor's Picks</span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-bold tracking-tight text-gray-900">Featured Stories</h2>
                <p class="mt-3 text-gray-500 text-lg">Hand-picked articles you don't want to miss</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-8">
                @foreach ($featuredPosts->take(2) as $post)
                    <article class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                        <div class="relative h-72 overflow-hidden">
                            <a href="{{ route('posts.show', $post) }}">
                                <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80' }}"
                                     alt="{{ $post->title }}"
                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            </a>
                            <div class="absolute top-4 left-4">
                                <a href="{{ route('categories.show', $post->category) }}"
                                   class="px-4 py-1.5 bg-white/95 backdrop-blur-sm text-xs font-bold text-indigo-700 rounded-full shadow-lg hover:bg-white transition">
                                    {{ $post->category->name }}
                                </a>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>

                        <div class="p-8">
                            <h3 class="text-2xl font-bold leading-tight text-gray-900 group-hover:text-indigo-600 transition-colors line-clamp-2">
                                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-4 text-gray-600 line-clamp-2">{{ Str::limit($post->excerpt ?? strip_tags($post->content), 140) }}</p>

                            <div class="mt-6 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name).'&background=4F46E5&color=fff' }}"
                                         alt="{{ $post->user->name }}"
                                         class="w-10 h-10 rounded-xl object-cover ring-2 ring-white shadow">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">{{ $post->user->name }}</p>
                                        <div class="flex items-center gap-2 text-gray-500 text-xs">
                                            <span>{{ $post->published_at?->format('M j, Y') }}</span>
                                            <span>•</span>
                                            <span>{{ ceil(str_word_count(strip_tags($post->content ?? '')) / 200) }} min read</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span class="text-sm">{{ number_format($post->views ?? 0) }}</span>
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
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20" id="latest-posts">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Feed -->
            <div class="flex-1 lg:w-2/3">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-gray-900">Latest Posts</h2>
                        <p class="text-gray-500 mt-1">Fresh content from the community</p>
                    </div>
                    <a href="{{ route('posts.index') }}"
                       class="hidden sm:flex items-center gap-2 px-5 py-2.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-medium rounded-xl transition-all duration-300 group">
                        View all
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition">
                        View all posts
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <aside class="lg:w-1/3 space-y-8">
                <!-- About Card -->
                <div class="relative bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl p-8 overflow-hidden group">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/30 transition-colors duration-500"></div>
                    <div class="absolute -top-20 -right-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative">
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mb-4 backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-2">{{ config('app.name', 'BlogSite') }}</h3>
                        <p class="text-indigo-100 leading-relaxed">
                            A vibrant community of developers, engineers, and tech enthusiasts sharing deep insights, tutorials, and career stories.
                        </p>
                        <a href="{{ route('about') }}" class="mt-6 inline-flex items-center gap-2 px-6 py-3 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white font-semibold rounded-xl transition-all duration-300 group">
                            Learn more
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100"
                     x-data="newsletter()"
                     x-init="initNewsletter()"
                     x-cloak>
                    <template x-if="!subscribed">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">Stay in the loop</h3>
                                    <p class="text-sm text-gray-500">No spam, just great content</p>
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm mb-6">Weekly digest of the best developer articles. Zero spam. Unsubscribe anytime.</p>

                            <form @submit.prevent="subscribe" class="space-y-3">
                                <input type="email"
                                       x-model="email"
                                       placeholder="you@example.com"
                                       class="w-full px-5 py-3 rounded-xl border border-gray-200 focus:border-indigo-300 focus:ring-2 focus:ring-indigo-100 outline-none transition"
                                       required>
                                <button type="submit"
                                        :disabled="loading"
                                        class="w-full py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold rounded-xl transition-all duration-300 disabled:opacity-70 disabled:cursor-not-allowed">
                                    <span x-show="!loading">Subscribe Free →</span>
                                    <span x-show="loading" class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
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
                        <div class="text-center py-6 animate-fade-in">
                            <div class="mx-auto w-20 h-20 bg-green-100 rounded-2xl flex items-center justify-center mb-4">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900">You're in! 🎉</h4>
                            <p class="text-gray-600 mt-2 text-sm">Check your inbox for the confirmation email.</p>
                        </div>
                    </template>
                </div>

                <!-- Popular Tags -->
                @if(isset($popularTags) && $popularTags->count() > 0)
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Popular Tags
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($popularTags as $tag)
                            <a href="{{ route('tags.show', $tag) }}"
                               class="px-3 py-1.5 bg-gray-100 hover:bg-indigo-100 text-gray-700 hover:text-indigo-700 text-sm rounded-full transition-all duration-200">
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
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .animation-delay-100 {
            animation-delay: 0.1s;
        }

        .animation-delay-200 {
            animation-delay: 0.2s;
        }

        .animation-delay-300 {
            animation-delay: 0.3s;
        }

        .animation-delay-400 {
            animation-delay: 0.4s;
        }

        /* Line clamp utilities */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Alpine.js cloak */
        [x-cloak] {
            display: none !important;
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
                        await new Promise(resolve => setTimeout(resolve, 1000));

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
