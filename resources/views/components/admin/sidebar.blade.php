<div class="w-64 bg-white shadow-md">
    <div class="p-4">
        <h2 class="text-xl font-bold">Admin Panel</h2>
    </div>
    <nav class="mt-5">
        <a href="{{ route('admin.dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Dashboard</a>
        <a href="{{ route('admin.users') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Users</a>
        <a href="{{ route('admin.posts') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Posts</a>
        <a href="{{ route('admin.categories') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Categories</a>
        <a href="{{ route('admin.tags') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Tags</a>
        <a href="{{ route('admin.comments') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-200">Comments</a>
    </nav>
</div>
