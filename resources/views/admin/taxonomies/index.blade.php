<x-app-layout>
    <div class="flex">
        <x-admin.sidebar />

        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-6">Manage Categories & Tags</h1>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Categories -->
                <div>
                    <h2 class="text-2xl font-bold mb-4">Categories</h2>
                    <div class="bg-white shadow-md rounded-lg p-6">
                        <form action="{{ route('admin.taxonomies.store') }}" method="POST" class="mb-6">
                            @csrf
                            <input type="hidden" name="type" value="categories">
                            <div class="flex items-center">
                                <input type="text" name="name" class="w-full border-gray-300 rounded-l-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="New category name" required>
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r-lg hover:bg-indigo-700">Add</button>
                            </div>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </form>

                        <table class="min-w-full bg-white">
                            <tbody class="text-gray-700">
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="py-3 px-4">{{ $category->name }}</td>
                                        <td class="py-3 px-4 text-right">
                                            <form action="{{ route('admin.taxonomies.destroy', $category->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="type" value="categories">
                                                <button type="button" @click="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-4 text-center" colspan="2">No categories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $categories->links() }}
                        </div>
                    </div>
                </div>

                <!-- Tags -->
                <div>
                    <h2 class="text-2xl font-bold mb-4">Tags</h2>
                    <div class="bg-white shadow-md rounded-lg p-6">
                        <form action="{{ route('admin.taxonomies.store') }}" method="POST" class="mb-6">
                            @csrf
                            <input type="hidden" name="type" value="tags">
                            <div class="flex items-center">
                                <input type="text" name="name" class="w-full border-gray-300 rounded-l-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="New tag name" required>
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-r-lg hover:bg-indigo-700">Add</button>
                            </div>
                             @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </form>

                        <table class="min-w-full bg-white">
                            <tbody class="text-gray-700">
                                @forelse ($tags as $tag)
                                    <tr>
                                        <td class="py-3 px-4">{{ $tag->name }}</td>
                                        <td class="py-3 px-4 text-right">
                                            <form action="{{ route('admin.taxonomies.destroy', $tag->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="type" value="tags">
                                                <button type="button" @click="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="text-red-600 hover:underline">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-4 text-center" colspan="2">No tags found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-4">
                            {{ $tags->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
