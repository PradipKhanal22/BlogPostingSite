<x-admin-layout>
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold">Manage Posts</h1>
                <a href="{{ route('admin.posts.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Create Post</a>
            </div>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Title</th>
                            <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Author</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Category</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Status</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @forelse ($posts as $post)
                            <tr>
                                <td class="w-1/3 text-left py-3 px-4">{{ $post->title }}</td>
                                <td class="w-1/3 text-left py-3 px-4">{{ $post->user->name }}</td>
                                <td class="text-left py-3 px-4">{{ $post->category->name }}</td>
                                <td class="text-left py-3 px-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                        {{ $post->status == 'published' ? 'bg-green-200 text-green-800' : ($post->status == 'pending' ? 'bg-orange-200 text-orange-800' : 'bg-yellow-200 text-yellow-800') }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                </td>
                                <td class="text-left py-3 px-4">
                                    @if($post->status === 'pending')
                                        <form action="{{ route('admin.posts.approve', $post) }}" method="POST" class="inline-block mr-2">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:underline font-medium">Approve</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-block ml-4">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" @click="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No posts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>
</x-admin-layout>
