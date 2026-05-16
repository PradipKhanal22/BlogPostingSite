<x-app-layout>
    <div class="py-12 bg-gray-50 dark:bg-gray-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="text-center mb-12">
                <div class="inline-flex items-center justify-center gap-2 px-4 py-1.5 bg-indigo-50 dark:bg-indigo-950/40 rounded-full mb-4">
                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span class="text-sm font-medium text-indigo-600 dark:text-indigo-400">Browse by Topic</span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-bold text-gray-900 dark:text-white tracking-tight mb-4">
                    Explore by <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Categories</span>
                </h1>
                <p class="max-w-2xl mx-auto text-lg text-gray-600 dark:text-gray-400">
                    Discover articles across various topics and find what interests you most.
                </p>
            </div>

            <!-- Category Stats Bar -->
            <div class="bg-white dark:bg-gray-900 rounded-xl p-4 mb-8 border border-gray-100 dark:border-gray-800 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Total Categories:</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ method_exists($categories, 'total') ? $categories->total() : $categories->count() }}</span>
                        </div>
                        <div class="w-px h-6 bg-gray-200 dark:bg-gray-700"></div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Total Articles:</span>
                            <span class="font-semibold text-gray-900 dark:text-white">{{ $categories->sum('posts_count') }}</span>
                        </div>
                    </div>

                    <!-- Search Input -->
                    <div class="relative">
                        <input type="text"
                               id="category-search"
                               placeholder="Search categories..."
                               class="pl-9 pr-4 py-2 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent w-64">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Categories Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" id="categories-grid">
                @foreach ($categories as $category)
                    <div class="category-card" data-category-name="{{ strtolower($category->name) }}">
                        <a href="{{ route('categories.show', $category->slug) }}"
                           class="group block bg-white dark:bg-gray-900 rounded-xl hover:shadow-md transition-shadow duration-200 border border-gray-100 dark:border-gray-800 overflow-hidden">

                            <!-- Card Header with Icon -->
                            <div class="p-6 pb-4">
                                <div class="flex items-start justify-between">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/50 dark:to-purple-950/50 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                    </div>
                                    <div class="flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        <span>{{ $category->posts_count }}</span>
                                    </div>
                                </div>

                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-4 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                    {{ $category->name }}
                                </h3>

                                <p class="text-gray-600 dark:text-gray-400 text-sm mt-2 line-clamp-2">
                                    {{ $category->description ?? 'Explore articles, tutorials, and insights about ' . $category->name . '.' }}
                                </p>
                            </div>

                            <!-- Card Footer -->
                            <div class="px-6 py-3 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-100 dark:border-gray-800">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">
                                        {{ $category->posts_count }} {{ Str::plural('article', $category->posts_count) }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-indigo-600 dark:text-indigo-400 font-medium">
                                        Browse
                                        <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Empty State -->
            @if($categories->isEmpty())
                <div class="text-center py-16 bg-white dark:bg-gray-900 rounded-xl border border-gray-100 dark:border-gray-800 shadow-sm">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-1">No categories found</h3>
                    <p class="text-gray-500 dark:text-gray-400">Check back later for new topics!</p>
                </div>
            @endif

            <!-- Pagination -->
            @if(method_exists($categories, 'hasPages') && $categories->hasPages())
                <div class="mt-10">
                    @if(method_exists($categories, 'links'))
                        {{ $categories->links() }}
                    @endif
                </div>
            @endif
        </div>
    </div>

    <style>
        /* Line clamp for description */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Smooth transitions */
        .transition-shadow {
            transition-property: box-shadow;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }

        .transition-transform {
            transition-property: transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }

        .transition-colors {
            transition-property: color, background-color;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }

        /* Dark mode support */
        .dark {
            color-scheme: dark;
        }

        /* Pagination styling */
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
            font-size: 0.875rem;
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

        /* Category card subtle hover effect */
        .category-card a {
            transition: box-shadow 0.2s ease;
        }
    </style>

    <script>
        // Simple search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('category-search');
            if (!searchInput) return;

            const categories = document.querySelectorAll('.category-card');
            const grid = document.getElementById('categories-grid');
            let searchTimeout;

            function filterCategories() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                let visibleCount = 0;

                categories.forEach(card => {
                    const categoryName = card.getAttribute('data-category-name');
                    if (searchTerm === '' || categoryName.includes(searchTerm)) {
                        card.style.display = '';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Show/hide empty state message if needed
                let emptyState = document.getElementById('search-empty-state');
                if (visibleCount === 0 && searchTerm !== '') {
                    if (!emptyState) {
                        emptyState = document.createElement('div');
                        emptyState.id = 'search-empty-state';
                        emptyState.className = 'col-span-full text-center py-12';
                        emptyState.innerHTML = `
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-800 mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <p class="text-gray-500 dark:text-gray-400">No categories matching "<span id="search-term"></span>"</p>
                        `;
                        grid.appendChild(emptyState);
                    }
                    document.getElementById('search-term').textContent = searchTerm;
                    emptyState.style.display = '';
                } else if (emptyState) {
                    emptyState.style.display = 'none';
                }
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(filterCategories, 150);
            });
        });
    </script>
</x-app-layout>
