<x-admin-layout>
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit Banner</h1>
        <p class="mt-1 text-sm text-gray-500">Update the popup banner content and image.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.banners.partials.form', ['banner' => $banner])
        </form>
    </div>
</x-admin-layout>
