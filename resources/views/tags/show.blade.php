<x-app-layout>
    <div class="container mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold mb-8 text-center">Posts tagged with #{{ $tag->name }}</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($posts as $post)
                <x-blog-card :post="$post" />
            @empty
                <p class="text-center col-span-3">No posts found with this tag.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
</x-app-layout>
