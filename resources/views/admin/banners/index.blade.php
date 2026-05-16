<x-admin-layout>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Manage Banners</h1>
            <p class="mt-1 text-sm text-gray-500">Control the homepage popup banners shown to readers.</p>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            Create Banner
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Banner</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Preview</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($banners as $banner)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-6 py-4">
                            <div class="max-w-md">
                                <p class="font-semibold text-gray-900">{{ $banner->title }}</p>
                                <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $banner->description }}</p>
                                @if($banner->button_text)
                                    <p class="mt-2 text-xs font-medium text-indigo-600">CTA: {{ $banner->button_text }}</p>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}" class="h-16 w-28 rounded-xl object-cover ring-1 ring-gray-200">
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $banner->display_order }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $banner->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $banner->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap items-center gap-3 text-sm font-medium">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="text-indigo-600 hover:text-indigo-800">Edit</a>

                                <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-emerald-600 hover:text-emerald-800">
                                        {{ $banner->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">No banners created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $banners->links() }}
    </div>
</x-admin-layout>
