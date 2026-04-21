<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <!-- Featured Posts -->
        @if($featuredPosts->count() > 0)
        <div class="mb-12">
            <h2 class="text-3xl font-bold mb-6 border-b pb-2 text-gray-800">Featured Posts</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($featuredPosts as $post)
                    <x-blog-card :post="$post" />
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Latest Posts -->
            <div class="w-full lg:w-2/3">
                <h2 class="text-3xl font-bold mb-6 border-b pb-2 text-gray-800">Latest Posts</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach ($latestPosts as $post)
                        <x-blog-card :post="$post" />
                    @endforeach
                </div>
            </div>

            <!-- Sidebar -->
            <div class="w-full lg:w-1/3 space-y-8">
                <!-- Popular Categories -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold mb-4 text-gray-800">Popular Categories</h3>
                    <ul class="space-y-2">
                        @foreach ($popularCategories as $category)
                            <li>
                                <a href="{{ route('categories.show', $category) }}" class="flex justify-between items-center text-indigo-600 hover:text-indigo-800 transition-colors">
                                    <span class="font-medium">{{ $category->name }}</span>
                                    <span class="bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ $category->posts_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
