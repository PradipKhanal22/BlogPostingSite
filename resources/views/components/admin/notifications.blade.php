<div x-data="{ open: false }" class="relative" @click.away="open = false">
    <button @click="open = !open" class="relative w-10 h-10 flex items-center justify-center text-gray-500 hover:bg-gray-100 hover:text-gray-700 rounded-full transition focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>

        @if(auth()->user()->unreadNotifications->count() > 0)
            <span class="absolute top-1 right-1 flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-red-500 rounded-full border-2 border-white leading-none">
                {{ auth()->user()->unreadNotifications->count() > 9 ? '9+' : auth()->user()->unreadNotifications->count() }}
            </span>
        @endif
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute right-0 mt-2 w-96 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50"
         style="display: none;">

        {{-- Header --}}
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <div>
                <h3 class="text-sm font-bold text-gray-900">Notifications</h3>
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <p class="text-xs text-gray-500">{{ auth()->user()->unreadNotifications->count() }} unread</p>
                @endif
            </div>
            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('admin.notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold">Mark all read</button>
                </form>
            @endif
        </div>

        {{-- Notification List --}}
        <div class="max-h-96 overflow-y-auto divide-y divide-gray-50">
            @forelse(auth()->user()->unreadNotifications as $notification)
                @php $type = $notification->data['type'] ?? 'post'; @endphp

                @if($type === 'contact')
                    {{-- Contact Message --}}
                    <a href="{{ route('admin.contacts.index') }}" class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 transition">
                        <div class="flex-shrink-0 w-9 h-9 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-800 leading-snug">
                                <span class="font-semibold">{{ $notification->data['name'] }}</span> sent a new contact message
                            </p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ $notification->data['subject'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                    </a>

                @elseif($type === 'subscriber')
                    {{-- Newsletter Subscriber --}}
                    <a href="{{ route('admin.subscribers.index') }}" class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 transition">
                        <div class="flex-shrink-0 w-9 h-9 bg-green-100 text-green-600 rounded-full flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-800 leading-snug">
                                New newsletter subscriber
                            </p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ $notification->data['email'] }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                    </a>

                @else
                    {{-- Post Approval --}}
                    <a href="{{ route('admin.posts.index') }}" class="flex items-start gap-3 px-5 py-4 hover:bg-gray-50 transition">
                        <div class="flex-shrink-0 w-9 h-9 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-800 leading-snug">
                                <span class="font-semibold">{{ $notification->data['user'] ?? 'Someone' }}</span> submitted a post for approval
                            </p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ \Illuminate\Support\Str::limit($notification->data['title'] ?? '', 40) }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                @endif
            @empty
                <div class="px-5 py-10 text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <p class="text-sm text-gray-500 font-medium">All caught up!</p>
                    <p class="text-xs text-gray-400 mt-1">No new notifications.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
