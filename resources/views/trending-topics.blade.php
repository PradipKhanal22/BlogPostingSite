<x-app-layout>
    <!-- Hero Section -->
    <div class="relative w-full bg-gradient-to-br from-orange-600 via-red-500 to-pink-600 dark:from-orange-800 dark:via-red-700 dark:to-pink-800 overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-32 -right-32 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1000ms;"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 mb-6">
                        <svg class="w-5 h-5 text-white mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                        </svg>
                        <span class="text-sm font-medium text-white">What's Hot Right Now</span>
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight leading-tight">
                        Trending <span class="text-orange-200">Topics</span>
                    </h1>
                    <p class="text-lg text-orange-100 mb-8 leading-relaxed max-w-lg">
                        Discover the hottest topics in tech right now. From breaking developments to emerging trends, stay ahead of the curve with our most talked-about content.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#content" class="inline-flex items-center justify-center px-6 py-3 bg-white text-orange-600 font-semibold rounded-lg hover:bg-orange-50 transition-colors duration-200">
                            Explore Topics
                        </a>
                        <a href="{{ route('posts.index') }}" class="inline-flex items-center justify-center px-6 py-3 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-colors duration-200">
                            View All Posts
                        </a>
                    </div>
                </div>

                <!-- Right Visual -->
                <div class="hidden lg:flex justify-center items-center">
                    <div class="relative w-64 h-64">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-white/5 rounded-3xl transform rotate-45 blur-2xl"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-full h-full text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="relative bg-gray-50 dark:bg-gray-900 py-16 lg:py-24">
        <!-- Background pattern -->
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(#1f2937_0.8px,transparent_1px)] [background-size:40px_40px] opacity-0 dark:opacity-30"></div>

        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-12" id="content">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-3 tracking-tight">
                    What's Trending This Week
                </h2>
                <p class="text-gray-600 dark:text-gray-400">
                    Curated topics gaining momentum in the developer community
                </p>
            </div>

            <!-- Trending Topics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                <!-- Trending Topic 1 -->
                <div class="group bg-white dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700 hover:border-orange-500/50 dark:hover:border-orange-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-orange-500/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-orange-100 dark:bg-orange-900/30 rounded-lg group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 text-xs font-bold rounded-full">TRENDING</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Artificial Intelligence</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        Latest breakthroughs in AI, machine learning models, and their practical applications in development.
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-500">847 posts</span>
                        <a href="{{ route('categories.index') }}" class="text-orange-600 dark:text-orange-400 hover:text-orange-700 font-medium text-sm">Explore →</a>
                    </div>
                </div>

                <!-- Trending Topic 2 -->
                <div class="group bg-white dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700 hover:border-red-500/50 dark:hover:border-red-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-red-500/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-red-100 dark:bg-red-900/30 rounded-lg group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-xs font-bold rounded-full">TRENDING</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Cybersecurity</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        Best practices for secure coding, vulnerability management, and protecting applications from threats.
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-500">623 posts</span>
                        <a href="{{ route('categories.index') }}" class="text-red-600 dark:text-red-400 hover:text-red-700 font-medium text-sm">Explore →</a>
                    </div>
                </div>

                <!-- Trending Topic 3 -->
                <div class="group bg-white dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700 hover:border-pink-500/50 dark:hover:border-pink-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-pink-500/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-pink-100 dark:bg-pink-900/30 rounded-lg group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5.36 4.24l-.707-.707M5.63 5.63l.707.707" />
                            </svg>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 bg-pink-100 dark:bg-pink-900/30 text-pink-700 dark:text-pink-400 text-xs font-bold rounded-full">TRENDING</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Web Development</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        Modern frameworks, frontend technologies, and best practices for building responsive web applications.
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-500">1,024 posts</span>
                        <a href="{{ route('categories.index') }}" class="text-pink-600 dark:text-pink-400 hover:text-pink-700 font-medium text-sm">Explore →</a>
                    </div>
                </div>

                <!-- Trending Topic 4 -->
                <div class="group bg-white dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700 hover:border-yellow-500/50 dark:hover:border-yellow-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-yellow-500/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-yellow-100 dark:bg-yellow-900/30 rounded-lg group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 text-xs font-bold rounded-full">TRENDING</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">DevOps & Cloud</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        Cloud platforms, containerization, CI/CD pipelines, and infrastructure as code practices.
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-500">756 posts</span>
                        <a href="{{ route('categories.index') }}" class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-700 font-medium text-sm">Explore →</a>
                    </div>
                </div>

                <!-- Trending Topic 5 -->
                <div class="group bg-white dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700 hover:border-purple-500/50 dark:hover:border-purple-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-purple-500/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-purple-100 dark:bg-purple-900/30 rounded-lg group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 text-xs font-bold rounded-full">TRENDING</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Mobile Development</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        Cross-platform development, native apps, and latest mobile technologies and frameworks.
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-500">542 posts</span>
                        <a href="{{ route('categories.index') }}" class="text-purple-600 dark:text-purple-400 hover:text-purple-700 font-medium text-sm">Explore →</a>
                    </div>
                </div>

                <!-- Trending Topic 6 -->
                <div class="group bg-white dark:bg-gray-800/50 rounded-xl p-6 border border-gray-200 dark:border-gray-700 hover:border-green-500/50 dark:hover:border-green-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-green-500/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-12 h-12 flex items-center justify-center bg-green-100 dark:bg-green-900/30 rounded-lg group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs font-bold rounded-full">TRENDING</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Testing & QA</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        Automated testing strategies, testing frameworks, and quality assurance best practices.
                    </p>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-500">421 posts</span>
                        <a href="{{ route('categories.index') }}" class="text-green-600 dark:text-green-400 hover:text-green-700 font-medium text-sm">Explore →</a>
                    </div>
                </div>
            </div>

            <!-- CTA Back -->
            <div class="flex justify-center gap-4">
                <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-orange-600 hover:bg-orange-700 dark:bg-orange-600 dark:hover:bg-orange-500 text-white font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Explore All Posts
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
