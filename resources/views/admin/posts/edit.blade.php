<x-app-layout>
    <div class="flex">
        <x-admin.sidebar />

        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-6">Edit Post</h1>

            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('posts.partials.form')
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
