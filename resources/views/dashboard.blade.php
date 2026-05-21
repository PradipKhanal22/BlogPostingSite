<x-dynamic-component :component="Auth::user()->role === 'admin' ? 'admin-layout' : 'app-layout'">
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Top Section: Welcome & Stats -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center gap-6 mb-8">
                    <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&color=4F46E5&background=EEF2FF&size=128' }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-4 border-indigo-50 shadow-sm">
                    <div class="text-center md:text-left">
                        <h1 class="text-3xl font-extrabold text-gray-900">Welcome back, {{ $user->name }}!</h1>
                        <p class="text-gray-500 mt-1">Manage your posts, track performance, and write your next great idea.</p>
                    </div>
                    <div class="md:ml-auto mt-4 md:mt-0">
                        <div class="flex items-center gap-3">
                            <div class="relative" id="notification-bell">
                                <button id="notifToggle" class="relative inline-flex items-center justify-center p-2 bg-white border rounded-full text-gray-600 hover:text-gray-800 hover:shadow-sm transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    @if($unreadCount > 0)
                                        <span id="notifCount" class="absolute -top-1 -end-1 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-semibold leading-none text-white bg-red-600 rounded-full">{{ $unreadCount }}</span>
                                    @endif
                                </button>
                                <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border rounded-lg shadow-lg z-50">
                                    <div class="p-3 border-b flex items-center justify-between">
                                        <span class="font-semibold">Notifications</span>
                                        <button id="markAllRead" class="text-sm text-indigo-600 hover:underline">Mark all read</button>
                                    </div>
                                    <div class="max-h-60 overflow-y-auto">
                                        @forelse($unreadNotifications as $notification)
                                            <div class="p-3 border-b hover:bg-gray-50 flex items-start gap-3">
                                                <div class="flex-1">
                                                    <div class="text-sm text-gray-800">
                                                        @if(isset($notification->data['message']))
                                                            {{ $notification->data['message'] }}
                                                        @elseif(isset($notification->data['title']))
                                                            {{ $notification->data['title'] }}
                                                        @else
                                                            {{ class_basename($notification->type) }}
                                                        @endif
                                                    </div>
                                                    <div class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</div>
                                                </div>
                                                <div>
                                                    <button data-id="{{ $notification->id }}" class="mark-read-btn text-sm text-indigo-600">Mark</button>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="p-4 text-center text-sm text-gray-500">No new notifications</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('posts.create') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-sm hover:shadow-md gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Write New Post
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 border-t border-gray-100 pt-8">
                    <!-- Stat Card: Total Posts -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-center">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Total Posts</p>
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($totalPosts) }}</p>
                    </div>
                    <!-- Stat Card: Published -->
                    <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100 text-center">
                        <p class="text-sm font-medium text-indigo-600 uppercase tracking-wider mb-1">Published</p>
                        <p class="text-3xl font-bold text-indigo-900">{{ number_format($publishedPosts) }}</p>
                    </div>
                    <!-- Stat Card: Drafts -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-center">
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Drafts</p>
                        <p class="text-3xl font-bold text-gray-900">{{ number_format($draftPosts) }}</p>
                    </div>
                    <!-- Stat Card: Total Views -->
                    <div class="bg-purple-50 rounded-xl p-4 border border-purple-100 text-center">
                        <p class="text-sm font-medium text-purple-600 uppercase tracking-wider mb-1">Total Views</p>
                        <p class="text-3xl font-bold text-purple-900">{{ number_format($totalViews) }}</p>
                    </div>
                    <!-- Stat Card: Total Comments -->
                    <div class="bg-green-50 rounded-xl p-4 border border-green-100 text-center">
                        <p class="text-sm font-medium text-green-600 uppercase tracking-wider mb-1">Comments</p>
                        <p class="text-3xl font-bold text-green-900">{{ number_format($totalComments) }}</p>
                    </div>
                </div>
            </div>

            <!-- Followers & Following Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Followers</h3>
                        <a href="{{ route('users.followers', $user->id) }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        @forelse($recentFollowers as $follower)
                            <a href="{{ route('users.show', $follower) }}" class="flex flex-col items-center text-center p-2 hover:bg-gray-50 rounded">
                                <img src="{{ $follower->profile_image ? asset('storage/' . $follower->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($follower->name).'&color=64748B&background=F8FAFC&size=96' }}" alt="{{ $follower->name }}" class="w-16 h-16 rounded-full object-cover mb-2">
                                <div class="text-sm font-medium text-gray-800 truncate" title="{{ $follower->name }}">{{ $follower->name }}</div>
                            </a>
                        @empty
                            <div class="p-4 text-sm text-gray-500">You have no followers yet.</div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Following</h3>
                        <a href="{{ route('users.following', $user->id) }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        @forelse($recentFollowing as $followed)
                            <a href="{{ route('users.show', $followed) }}" class="flex flex-col items-center text-center p-2 hover:bg-gray-50 rounded">
                                <img src="{{ $followed->profile_image ? asset('storage/' . $followed->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($followed->name).'&color=64748B&background=F8FAFC&size=96' }}" alt="{{ $followed->name }}" class="w-16 h-16 rounded-full object-cover mb-2">
                                <div class="text-sm font-medium text-gray-800 truncate" title="{{ $followed->name }}">{{ $followed->name }}</div>
                            </a>
                        @empty
                            <div class="p-4 text-sm text-gray-500">You are not following anyone yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Analytics Section (Row 1) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Performance Overview -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8" id="analytics-section">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-bold text-gray-900">Top Performing Posts</h2>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full tracking-wider uppercase">Most Viewed</span>
                    </div>
                    <div class="h-80">
                        <canvas id="performanceChart"></canvas>
                    </div>
                </div>

                <!-- Category Breakdown -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-bold text-gray-900">Category Distribution</h2>
                    </div>
                    <div class="h-80">
                        <canvas id="userCategoryChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Analytics Section (Row 2) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Post Status -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-bold text-gray-900">Post Status</h2>
                    </div>
                    <div class="h-64">
                        <canvas id="userStatusChart"></canvas>
                    </div>
                </div>

                <!-- Comment Activity -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-bold text-gray-900">Recent Comments</h2>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full tracking-wider uppercase">Engagement</span>
                    </div>
                    <div class="h-64">
                        <canvas id="userCommentChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- My Posts Section -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-900">My Posts</h2>
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold">{{ $posts->count() }} total</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                <th class="p-4 font-semibold w-1/3">Title</th>
                                <th class="p-4 font-semibold">Category</th>
                                <th class="p-4 font-semibold">Status</th>
                                <th class="p-4 font-semibold">Date</th>
                                <th class="p-4 font-semibold text-center">Views</th>
                                <th class="p-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse($posts as $post)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=100&q=80' }}" alt="{{ $post->title }}" class="w-10 h-10 rounded object-cover">
                                            <a href="{{ route('posts.show', $post) }}" class="font-medium text-gray-900 hover:text-indigo-600 transition">{{ $post->title }}</a>
                                        </div>
                                    </td>
                                    <td class="p-4 text-gray-500">
                                        {{ $post->category ? $post->category->name : 'Uncategorized' }}
                                    </td>
                                    <td class="p-4">
                                        @if($post->status === 'published')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Published
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Draft
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-gray-500">
                                        {{ $post->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="p-4 text-center font-semibold text-gray-600">
                                        {{ number_format($post->views) }}
                                    </td>
                                    <td class="p-4 text-right space-x-2">
                                        <a href="{{ route('posts.edit', $post) }}" class="inline-flex items-center px-3 py-1 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded transition text-sm font-medium">Edit</a>
                                        
                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" @click="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="inline-flex items-center px-3 py-1 bg-red-50 text-red-700 hover:bg-red-100 rounded transition text-sm font-medium">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500">
                                        <p class="mb-4">You haven't written any posts yet.</p>
                                        <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Write your first post</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Notification dropdown and AJAX mark-read handlers
        document.addEventListener('DOMContentLoaded', function() {
            const toggle = document.getElementById('notifToggle');
            const dropdown = document.getElementById('notifDropdown');
            const markAll = document.getElementById('markAllRead');

            if (toggle && dropdown) {
                toggle.addEventListener('click', function(e) {
                    dropdown.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!document.getElementById('notification-bell').contains(e.target)) {
                        if (!dropdown.classList.contains('hidden')) dropdown.classList.add('hidden');
                    }
                });
            }

            // Mark single notification read
            document.querySelectorAll('.mark-read-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                    const id = this.getAttribute('data-id');
                    fetch(`/notifications/${id}/read`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({})
                    }).then(r => {
                        if (r.ok) {
                            // remove this notification from the list
                            const node = this.closest('.p-3');
                            if (node) node.remove();
                            const countEl = document.getElementById('notifCount');
                            if (countEl) {
                                let c = parseInt(countEl.textContent || '0') - 1;
                                if (c <= 0) countEl.remove(); else countEl.textContent = c;
                            }
                            location.reload();
                        }
                    });
                });
            });

            // Mark all read
            if (markAll) {
                markAll.addEventListener('click', function() {
                    fetch(`/notifications/read-all`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({})
                    }).then(r => {
                        if (r.ok) {
                            location.reload();
                        }
                    });
                });
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('performanceChart').getContext('2d');
            const data = @json($postPerformance);
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.map(p => p.title.length > 20 ? p.title.substring(0, 20) + '...' : p.title),
                    datasets: [{
                        label: 'Total Views',
                        data: data.map(p => p.views),
                        backgroundColor: 'rgba(79, 70, 229, 0.7)',
                        hoverBackgroundColor: '#4F46E5',
                        borderRadius: 8,
                        borderSkipped: false,
                        barThickness: 40
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#111827',
                            padding: 12,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: '#F3F4F6' },
                            ticks: { font: { size: 12, weight: '500' } }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { font: { size: 12, weight: '600' } }
                        }
                    }
                }
            });

            // User Category Chart
            const catCtx = document.getElementById('userCategoryChart').getContext('2d');
            const catData = @json($userCategoryData);
            
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: catData.map(c => c.name),
                    datasets: [{
                        data: catData.map(c => c.count),
                        backgroundColor: ['#4F46E5', '#7C3AED', '#2563EB', '#059669', '#D97706'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '70%'
                }
            });

            // User Status Chart
            const statusCtx = document.getElementById('userStatusChart').getContext('2d');
            const statusData = @json($postStatusData);
            
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: statusData.map(d => d.label),
                    datasets: [{
                        data: statusData.map(d => d.count),
                        backgroundColor: ['#10B981', '#F59E0B'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            // User Comment Activity Chart
            const commentCtx = document.getElementById('userCommentChart').getContext('2d');
            const commentData = @json($userCommentActivity);
            
            new Chart(commentCtx, {
                type: 'line',
                data: {
                    labels: commentData.map(d => d.date),
                    datasets: [{
                        label: 'Comments',
                        data: commentData.map(d => d.count),
                        borderColor: '#EC4899',
                        backgroundColor: 'rgba(236, 72, 153, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#F3F4F6' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
    @endpush
</x-dynamic-component>
