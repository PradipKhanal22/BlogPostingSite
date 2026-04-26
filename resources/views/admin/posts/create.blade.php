<x-admin-layout>
            <h1 class="text-3xl font-bold mb-6">Create Post</h1>

            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('posts.partials.form', ['post' => new \App\Models\Post()])
                </form>
            </div>
</x-admin-layout>
