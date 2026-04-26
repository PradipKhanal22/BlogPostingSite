<x-admin-layout>
            <h1 class="text-3xl font-bold mb-6">Edit Post</h1>

            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('posts.partials.form')
                </form>
            </div>
</x-admin-layout>
