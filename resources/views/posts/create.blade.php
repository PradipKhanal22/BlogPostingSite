<x-app-layout>
    <div class="container mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold mb-8 text-center">Create a New Post</h1>

        <div class="max-w-4xl mx-auto">
            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('posts.partials.form')
            </form>
        </div>
    </div>
</x-app-layout>
