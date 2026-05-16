@php
    $titleValue = old('title', $banner->title);
    $descriptionValue = old('description', $banner->description);
    $buttonTextValue = old('button_text', $banner->button_text);
    $buttonLinkValue = old('button_link', $banner->button_link);
    $displayOrderValue = old('display_order', $banner->display_order ?? 0);
    $isActiveValue = old('is_active', $banner->exists ? $banner->is_active : true);
@endphp

<div
    x-data="{
        imagePreview: {{ $banner->image ? json_encode(asset('storage/' . $banner->image)) : 'null' }},
        handleFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                this.imagePreview = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }"
    class="space-y-6"
>
    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="title" class="mb-2 block text-sm font-medium text-gray-700">Title</label>
            <input id="title" name="title" type="text" value="{{ $titleValue }}" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="display_order" class="mb-2 block text-sm font-medium text-gray-700">Display Order</label>
            <input id="display_order" name="display_order" type="number" min="0" value="{{ $displayOrderValue }}" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('display_order')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="description" class="mb-2 block text-sm font-medium text-gray-700">Description</label>
        <textarea id="description" name="description" rows="5" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ $descriptionValue }}</textarea>
        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="button_text" class="mb-2 block text-sm font-medium text-gray-700">Button Text</label>
            <input id="button_text" name="button_text" type="text" value="{{ $buttonTextValue }}" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('button_text')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="button_link" class="mb-2 block text-sm font-medium text-gray-700">Button Link</label>
            <input id="button_link" name="button_link" type="text" value="{{ $buttonLinkValue }}" placeholder="/posts or https://example.com" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
            @error('button_link')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div>
            <label for="image" class="mb-2 block text-sm font-medium text-gray-700">Banner Image</label>
            <input id="image" name="image" type="file" accept="image/*" @change="handleFileChange($event)" class="block w-full rounded-xl border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-700 hover:file:bg-indigo-100">
            <p class="mt-2 text-xs text-gray-500">Recommended size: 1200x800px or larger.</p>
            @error('image')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">Preview</label>
            <div class="flex min-h-[180px] items-center justify-center overflow-hidden rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-3">
                <template x-if="imagePreview">
                    <img :src="imagePreview" alt="Banner preview" class="max-h-[160px] w-full rounded-xl object-cover shadow-sm">
                </template>
                <template x-if="!imagePreview">
                    <p class="text-sm text-gray-400">Choose an image to preview it here.</p>
                </template>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-6 rounded-2xl bg-gray-50 px-4 py-4">
        <label class="inline-flex items-center gap-3 text-sm font-medium text-gray-700">
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" {{ $isActiveValue ? 'checked' : '' }}>
            Active
        </label>
        <p class="text-sm text-gray-500">Inactive banners will not appear in the homepage popup.</p>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('admin.banners.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
        <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
            {{ $banner->exists ? 'Update Banner' : 'Create Banner' }}
        </button>
    </div>
</div>
