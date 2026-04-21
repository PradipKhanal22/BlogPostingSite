@push('styles')
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <style>
        .trix-button-group--file-tools { display: none !important; }
        trix-toolbar [data-trix-button-group="file-tools"] { display: none; }
        .trix-content { min-height: 250px; }
    </style>
@endpush

@push('scripts')
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <script>
        document.addEventListener('trix-file-accept', function(e) {
            e.preventDefault(); // Prevent file attachments in Trix for simplicity
        });
    </script>
@endpush

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 space-y-8">
    
    <!-- Title & Slug -->
    <div x-data="{ title: '{{ old('title', $post->title ?? '') }}' }">
        <label for="title" class="block text-sm font-semibold text-gray-700">Post Title</label>
        <input x-model="title" type="text" name="title" id="title" class="mt-2 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-lg py-3 px-4" placeholder="Enter a captivating title...">
        @error('title')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
        <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
            Slug: <span class="font-mono text-indigo-500 bg-indigo-50 px-1 rounded" x-text="title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '') || 'auto-generated-slug'"></span>
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Category -->
        <div>
            <label for="category_id" class="block text-sm font-semibold text-gray-700">Category</label>
            <select name="category_id" id="category_id" class="mt-2 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-3 px-4 bg-gray-50">
                <option value="" disabled selected>Select a category</option>
                @foreach (\App\Models\Category::all() as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tags -->
        <div>
            <label for="tags" class="block text-sm font-semibold text-gray-700">Tags (Multiple)</label>
            <select name="tags[]" id="tags" multiple class="mt-2 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-gray-50 h-[52px]">
                @foreach (\App\Models\Tag::all() as $tag)
                    <option value="{{ $tag->id }}" @selected(in_array($tag->id, old('tags', isset($post) ? $post->tags->pluck('id')->toArray() : [])))>{{ $tag->name }}</option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-1">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</p>
            @error('tags')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Featured Image -->
    <div>
        <label for="featured_image" class="block text-sm font-semibold text-gray-700 mb-2">Featured Image</label>
        
        @if (isset($post) && $post->featured_image)
            <div class="mb-4 relative group w-max">
                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="h-40 rounded-lg object-cover border border-gray-200 shadow-sm">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition rounded-lg">
                    <span class="text-white text-sm font-medium">Current Image</span>
                </div>
            </div>
        @endif
        
        <input type="file" name="featured_image" id="featured_image" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none p-2.5">
        @error('featured_image')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Excerpt -->
    <div>
        <label for="excerpt" class="block text-sm font-semibold text-gray-700">Short Excerpt</label>
        <p class="text-xs text-gray-500 mb-2">A brief summary of your post that appears on the homepage cards.</p>
        <textarea name="excerpt" id="excerpt" rows="3" class="mt-1 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-3 px-4">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
        @error('excerpt')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Content (Trix Editor) -->
    <div>
        <label for="content" class="block text-sm font-semibold text-gray-700 mb-2">Full Content</label>
        <input id="x-content" type="hidden" name="content" value="{{ old('content', $post->content ?? '') }}">
        <trix-editor input="x-content" class="trix-content prose max-w-none bg-white border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></trix-editor>
        @error('content')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status & Actions -->
    <div class="border-t border-gray-100 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="w-full md:w-1/3">
            <label for="status" class="sr-only">Status</label>
            <select name="status" id="status" class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-3 px-4 font-medium text-gray-700">
                <option value="draft" @selected(old('status', $post->status ?? '') == 'draft')>Save as Draft</option>
                <option value="published" @selected(old('status', $post->status ?? '') == 'published')>Publish Immediately</option>
            </select>
        </div>

        <div class="flex w-full md:w-auto justify-end space-x-4">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                Cancel
            </a>
            
            <button type="submit" name="action" value="{{ isset($post) ? 'update' : 'publish' }}" class="inline-flex items-center px-8 py-3 bg-indigo-600 border border-transparent rounded-lg font-bold text-white shadow-sm hover:bg-indigo-700 hover:shadow focus:outline-none transition transform hover:-translate-y-0.5 ease-in-out duration-150">
                {{ isset($post) ? 'Update Post' : 'Save & Publish' }}
            </button>
        </div>
    </div>
</div>
