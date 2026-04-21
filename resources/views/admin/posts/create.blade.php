<x-app-layout>
    <div class="flex">
        <x-admin.sidebar />

        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-6">Create Post</h1>

            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('posts.partials.form', ['post' => new \App\Models\Post()])
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
