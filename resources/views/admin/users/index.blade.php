<x-app-layout>
    <div class="flex">
        <x-admin.sidebar />

        <main class="flex-1 p-6">
            <h1 class="text-3xl font-bold mb-6">Manage Users</h1>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Name</th>
                            <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Role</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Joined</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @forelse ($users as $user)
                            <tr>
                                <td class="w-1/3 text-left py-3 px-4">{{ $user->name }}</td>
                                <td class="w-1/3 text-left py-3 px-4">{{ $user->email }}</td>
                                <td class="text-left py-3 px-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $user->role == 'admin' ? 'bg-red-200 text-red-800' : 'bg-blue-200 text-blue-800' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="text-left py-3 px-4">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="text-left py-3 px-4">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline-block ml-4">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" @click.prevent="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $users->links() }}
            </div>
        </main>
    </div>
</x-app-layout>
