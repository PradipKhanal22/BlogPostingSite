<x-app-layout>
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl tracking-tight mb-4">
                    Explore by <span class="text-indigo-600">Categories</span>
                </h1>
                <p class="max-w-2xl mx-auto text-xl text-gray-500">
                    Discover articles across various topics and find what interests you most.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="group relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 p-8 border border-gray-100 flex flex-col items-center text-center">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors">{{ $category->name }}</h3>
                        <p class="text-gray-500 mb-6 line-clamp-2 italic">
                            "{{ $category->description ?? 'Explore all posts related to ' . $category->name }}"
                        </p>
                        <div class="mt-auto inline-flex items-center text-sm font-semibold text-indigo-600 bg-indigo-50 px-4 py-2 rounded-full group-hover:bg-indigo-100 transition-colors">
                            {{ $category->posts_count }} {{ Str::plural('Article', $category->posts_count) }}
                            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4-4m4 4H7" /></svg>
                        </div>
                    </a>
                @endforeach
            </div>

            @if($categories->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl border-2 border-dashed border-gray-200">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No categories found</h3>
                    <p class="mt-1 text-sm text-gray-500">Check back later for new topics!</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
