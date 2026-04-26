<x-admin-layout>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Contact Messages</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $contacts->total() }} total messages</p>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
        @forelse($contacts as $contact)
            <div class="p-6 border-b border-gray-50 last:border-0 hover:bg-gray-50/50 transition group">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-4 flex-1 min-w-0">
                        <!-- Avatar -->
                        <div class="w-11 h-11 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0 font-bold text-indigo-600 text-lg">
                            {{ strtoupper(substr($contact->name, 0, 1)) }}
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mb-1">
                                <span class="font-semibold text-gray-900">{{ $contact->name }}</span>
                                <a href="mailto:{{ $contact->email }}" class="text-indigo-600 hover:underline text-sm">{{ $contact->email }}</a>
                                <span class="text-xs text-gray-400">{{ $contact->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm font-medium text-gray-700 mb-1">{{ $contact->subject }}</p>
                            <p class="text-sm text-gray-500 line-clamp-2">{{ $contact->message }}</p>
                        </div>
                    </div>

                    <!-- Delete -->
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="flex-shrink-0">
                        @csrf
                        @method('DELETE')
                        <button type="button"
                                @click="$dispatch('open-delete-modal', { form: $el.closest('form') })"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition opacity-0 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-16 text-center text-gray-400">
                <svg class="w-14 h-14 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z"/></svg>
                <p class="font-medium">No messages yet.</p>
            </div>
        @endforelse
    </div>

    @if($contacts->hasPages())
        <div class="mt-6">
            {{ $contacts->links() }}
        </div>
    @endif
</x-admin-layout>
