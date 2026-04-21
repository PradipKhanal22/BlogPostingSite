<x-app-layout>
    <div class="flex min-h-screen bg-gray-50">
        <!-- Sidebar Placeholder (Assumes x-admin.sidebar is styled nicely) -->
        <x-admin.sidebar />

        <main class="flex-1 p-8 lg:p-12">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900">Admin Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-500">Platform overview and management.</p>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        New Post
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Total Users</h3>
                    <p class="text-3xl font-extrabold text-indigo-600">{{ number_format($stats['users']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Total Posts</h3>
                    <p class="text-3xl font-extrabold text-purple-600">{{ number_format($stats['posts']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Total Views</h3>
                    <p class="text-3xl font-extrabold text-blue-600">{{ number_format($stats['views']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Comments</h3>
                    <p class="text-3xl font-extrabold text-green-600">{{ number_format($stats['comments']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Categories</h3>
                    <p class="text-3xl font-extrabold text-orange-600">{{ number_format($stats['categories']) }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-center">
                    <h3 class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-2">Tags</h3>
                    <p class="text-3xl font-extrabold text-pink-600">{{ number_format($stats['tags']) }}</p>
                </div>
            </div>

            <!-- Charts Section (Row 1) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                <!-- Post Views Trend -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Post Views Trend</h2>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded">Last 7 Days</span>
                    </div>
                    <div class="h-64">
                        <canvas id="viewsChart"></canvas>
                    </div>
                </div>

                <!-- User Growth -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">User Growth</h2>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded">New Signups</span>
                    </div>
                    <div class="h-64">
                        <canvas id="userGrowthChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts Section (Row 2) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
                <!-- Category Distribution -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 col-span-1">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Topics</h2>
                    </div>
                    <div class="h-64">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>

                <!-- Post Status -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 col-span-1">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Post Status</h2>
                    </div>
                    <div class="h-64">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- Comment Activity -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 col-span-1">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Comments</h2>
                    </div>
                    <div class="h-64">
                        <canvas id="commentActivityChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Posts Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900">Recent Posts</h3>
                        <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">View All</a>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @forelse ($recentPosts as $post)
                            <li class="p-6 hover:bg-gray-50 transition flex justify-between items-start gap-4">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="font-semibold text-gray-900 hover:text-indigo-600 transition block mb-1">{{ Str::limit($post->title, 50) }}</a>
                                    <p class="text-sm text-gray-500 flex items-center gap-2">
                                        <img src="{{ $post->user->profile_image ? asset('storage/' . $post->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($post->user->name) }}" alt="{{ $post->user->name }}" class="w-5 h-5 rounded-full object-cover">
                                        {{ $post->user->name }}
                                        <span class="text-gray-300">&bull;</span>
                                        {{ $post->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="shrink-0 flex items-center gap-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $post->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                </div>
                            </li>
                        @empty
                            <li class="p-6 text-center text-gray-500">No recent posts found.</li>
                        @endforelse
                    </ul>
                </div>

                <!-- Recent Comments List -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                        <h3 class="text-lg font-bold text-gray-900">Recent Comments</h3>
                        <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Manage Comments</a>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @forelse ($recentComments as $comment)
                            <li class="p-6 hover:bg-gray-50 transition">
                                <div class="flex items-start gap-3">
                                    <img src="{{ $comment->user->profile_image ? asset('storage/' . $comment->user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($comment->user->name) }}" alt="{{ $comment->user->name }}" class="w-8 h-8 rounded-full object-cover mt-1">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $comment->user->name }}
                                            <span class="text-gray-500 font-normal ml-1">commented on</span>
                                            <a href="{{ route('posts.show', $comment->post) }}" class="text-indigo-600 hover:underline">{{ Str::limit($comment->post->title, 25) }}</a>
                                        </p>
                                        <p class="text-sm text-gray-600 mt-1 italic">"{{ Str::limit($comment->body, 80) }}"</p>
                                        <p class="text-xs text-gray-400 mt-2">{{ $comment->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="shrink-0 pl-2">
                                        <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" @click.prevent="$dispatch('open-delete-modal', { form: $el.closest('form') })" class="text-red-500 hover:text-red-700 text-sm font-medium">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="p-6 text-center text-gray-500">No recent comments found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </main>
    </div>
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Views Chart
            const viewsCtx = document.getElementById('viewsChart').getContext('2d');
            const viewsData = @json($viewsTrend);
            
            new Chart(viewsCtx, {
                type: 'line',
                data: {
                    labels: viewsData.map(d => d.date),
                    datasets: [{
                        label: 'Total Views',
                        data: viewsData.map(d => d.total_views),
                        borderColor: '#4F46E5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointBackgroundColor: '#4F46E5',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#F3F4F6' },
                            ticks: { font: { size: 11 } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11 } }
                        }
                    }
                }
            });

            // Category Chart
            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            const catData = @json($categoryData);
            
            new Chart(categoryCtx, {
                type: 'doughnut',
                data: {
                    labels: catData.map(c => c.name),
                    datasets: [{
                        data: catData.map(c => c.count),
                        backgroundColor: [
                            '#4F46E5', '#7C3AED', '#2563EB', '#059669', '#D97706', '#DC2626', '#DB2777'
                        ],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: { size: 12 }
                            }
                        }
                    },
                    cutout: '70%'
                }
            });
            // User Growth Chart
            const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
            const userGrowthData = @json($userGrowth);
            
            new Chart(userGrowthCtx, {
                type: 'bar',
                data: {
                    labels: userGrowthData.map(d => d.date),
                    datasets: [{
                        label: 'New Users',
                        data: userGrowthData.map(d => d.count),
                        backgroundColor: '#7C3AED',
                        borderRadius: 6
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

            // Status Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            const statusData = @json($postStatusData);
            
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: statusData.map(d => d.label),
                    datasets: [{
                        data: statusData.map(d => d.count),
                        backgroundColor: ['#059669', '#F59E0B'],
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

            // Comment Activity Chart
            const commentCtx = document.getElementById('commentActivityChart').getContext('2d');
            const commentData = @json($commentActivity);
            
            new Chart(commentCtx, {
                type: 'line',
                data: {
                    labels: commentData.map(d => d.date),
                    datasets: [{
                        label: 'Comments',
                        data: commentData.map(d => d.count),
                        borderColor: '#DB2777',
                        backgroundColor: 'rgba(219, 39, 119, 0.1)',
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
</x-app-layout>
