<x-app-layout>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 dark:from-indigo-900 dark:via-purple-900 dark:to-pink-800 overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff15_1px,transparent_1px)] [background-size:50px_50px]"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-50 dark:from-gray-950 to-transparent opacity-20"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 mb-6">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                        <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                    </svg>
                    <span class="text-sm font-medium text-white">{{ $posts->total() }} Articles</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4 tracking-tight">
                    Explore Our <span class="bg-gradient-to-r from-yellow-200 to-pink-200 bg-clip-text text-transparent">Blog Posts</span>
                </h1>
                <p class="text-lg text-purple-100 mb-8 max-w-2xl mx-auto">
                    Discover insights, tutorials, and stories from our community of developers and tech enthusiasts.
                </p>

                <!-- Search Bar -->
                <div class="max-w-xl mx-auto">
                    <form action="{{ route('posts.index') }}" method="GET" class="relative">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search articles..."
                            class="w-full px-5 py-3 pl-12 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 focus:border-transparent transition-all"
                        >
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        @if(request('search'))
                            <a href="{{ route('posts.index') }}" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/60 hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 dark:bg-gray-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Filters Section -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 pb-4 border-b border-gray-200 dark:border-gray-800">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Filter by:</span>

                    <!-- Category Filter -->
                    <div class="relative">
                        <select
                            id="category-filter"
                            class="appearance-none bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-4 py-2 pr-8 text-sm text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer"
                            onchange="window.location.href = this.value"
                        >
                            <option value="{{ route('posts.index') }}">All Categories</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ route('posts.index', ['category' => $category->slug]) }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    <!-- Sort Options -->
                    <div class="relative">
                        <select
                            id="sort-filter"
                            class="appearance-none bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-4 py-2 pr-8 text-sm text-gray-700 dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 cursor-pointer"
                            onchange="updateSort(this.value)"
                        >
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                        <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>

                <!-- View Toggle -->
                <div class="flex items-center gap-2 bg-gray-100 dark:bg-gray-800 rounded-lg p-1">
                    <button onclick="setView('grid')" class="view-toggle-btn px-3 py-1.5 rounded-md text-sm font-medium transition-all" data-view="grid">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Grid
                    </button>
                    <button onclick="setView('list')" class="view-toggle-btn px-3 py-1.5 rounded-md text-sm font-medium transition-all" data-view="list">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        List
                    </button>
                </div>
            </div>

            <!-- Results Info -->
            <div class="flex justify-between items-center mb-6">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Showing <span class="font-medium text-gray-900 dark:text-white">{{ $posts->firstItem() ?? 0 }}</span>
                    to <span class="font-medium text-gray-900 dark:text-white">{{ $posts->lastItem() ?? 0 }}</span>
                    of <span class="font-medium text-gray-900 dark:text-white">{{ $posts->total() }}</span> results
                </p>
                @if(request('search') || request('category'))
                    <a href="{{ route('posts.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Clear filters
                    </a>
                @endif
            </div>

            <!-- Posts Grid/List View -->
            <div id="posts-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 transition-all duration-300">
                @forelse ($posts as $post)
                    <x-blog-card :post="$post" />
                @empty
                    <div class="col-span-full text-center py-16">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No posts found</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            @if(request('search'))
                                No articles matching "{{ request('search') }}" were found.
                            @elseif(request('category'))
                                No articles in this category yet.
                            @else
                                No blog posts have been published yet.
                            @endif
                        </p>
                        @if(request('search') || request('category'))
                            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                Browse all posts
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
                <div class="mt-12">
                    {{ $posts->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <style>
        .view-toggle-btn {
            transition: all 0.2s ease;
        }
        .view-toggle-btn.active {
            background-color: white;
            color: #4f46e5;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }
        .dark .view-toggle-btn.active {
            background-color: #1f2937;
            color: #818cf8;
        }

        /* Grid/List view transitions */
        .grid-view .grid {
            display: grid;
        }
        .list-view .grid {
            display: flex;
            flex-direction: column;
        }
        .list-view .grid > div {
            width: 100%;
        }

        /* Smooth pagination styling */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .pagination a {
            background-color: white;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }
        .dark .pagination a {
            background-color: #1f2937;
            color: #9ca3af;
            border-color: #374151;
        }
        .pagination a:hover {
            background-color: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
        .pagination .active span {
            background-color: #4f46e5;
            color: white;
            border-color: #4f46e5;
        }
    </style>

    <script>
        // View toggling functionality
        function setView(view) {
            localStorage.setItem('postsView', view);
            updateViewUI(view);

            const container = document.getElementById('posts-container');
            if (view === 'list') {
                container.classList.add('list-view');
                container.classList.remove('grid-view');
                container.classList.remove('md:grid-cols-2', 'lg:grid-cols-3');
                container.classList.add('flex', 'flex-col');
            } else {
                container.classList.remove('list-view');
                container.classList.add('grid-view');
                container.classList.remove('flex', 'flex-col');
                container.classList.add('md:grid-cols-2', 'lg:grid-cols-3');
            }
        }

        function updateViewUI(view) {
            document.querySelectorAll('.view-toggle-btn').forEach(btn => {
                if (btn.getAttribute('data-view') === view) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }

        // Sort update function
        function updateSort(value) {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', value);
            window.location.href = url.toString();
        }

        // Load saved view preference
        document.addEventListener('DOMContentLoaded', function() {
            const savedView = localStorage.getItem('postsView') || 'grid';
            setView(savedView);

            // Add animation to posts on load
            const cards = document.querySelectorAll('#posts-container > div');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 50);
            });
        });
    </script>
</x-app-layout>
