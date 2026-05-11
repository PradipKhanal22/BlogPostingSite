<x-app-layout>
    <!-- Hero Section -->
    <div class="relative w-full bg-gradient-to-br from-emerald-600 via-teal-500 to-cyan-600 dark:from-emerald-800 dark:via-teal-700 dark:to-cyan-800 overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-32 -left-32 w-64 h-64 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1000ms;"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 mb-6">
                        <svg class="w-5 h-5 text-white mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v1h8v-1zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-1a6 6 0 00-9-5.497A4 4 0 004 15v1h12z" />
                        </svg>
                        <span class="text-sm font-medium text-white">Community Leaders</span>
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight leading-tight">
                        Top <span class="text-teal-200">Writers</span>
                    </h1>
                    <p class="text-lg text-emerald-100 mb-8 leading-relaxed max-w-lg">
                        Meet the brilliant minds shaping the tech community. These prolific writers share their expertise, insights, and passion for technology.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#content" class="inline-flex items-center justify-center px-6 py-3 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-colors duration-200">
                            Meet the Writers
                        </a>
                        <a href="{{ route('posts.index') }}" class="inline-flex items-center justify-center px-6 py-3 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-colors duration-200">
                            Read Their Posts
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
                    Featured Writers
                </h2>
                <p class="text-gray-600 dark:text-gray-400">
                    Celebrating the authors who inspire and educate our community
                </p>
            </div>

            <!-- Top Writers Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
                <!-- Writer Card 1 -->
                <div class="group relative bg-white dark:bg-gray-800/50 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-emerald-500/50 dark:hover:border-emerald-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-emerald-500/10">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <div class="w-16 h-16 mb-4 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-full flex items-center justify-center text-2xl font-bold text-white">
                                    AJ
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Alex Johnson</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Full Stack Developer</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">124</div>
                                <p class="text-xs text-gray-500">Articles</p>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 leading-relaxed">
                            Passionate about modern web development and cloud technologies. Helping developers build better applications.
                        </p>
                        <div class="flex gap-2">
                            <div class="inline-flex items-center px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs rounded-full">Web Dev</div>
                            <div class="inline-flex items-center px-3 py-1 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs rounded-full">Backend</div>
                        </div>
                        <button class="mt-4 w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-medium rounded-lg transition-colors text-sm">
                            View Profile
                        </button>
                    </div>
                </div>

                <!-- Writer Card 2 -->
                <div class="group relative bg-white dark:bg-gray-800/50 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-teal-500/50 dark:hover:border-teal-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-teal-500/10">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-teal-500 to-cyan-500"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <div class="w-16 h-16 mb-4 bg-gradient-to-br from-teal-400 to-cyan-500 rounded-full flex items-center justify-center text-2xl font-bold text-white">
                                    SP
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Sarah Peterson</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">DevOps Engineer</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-teal-600 dark:text-teal-400">98</div>
                                <p class="text-xs text-gray-500">Articles</p>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 leading-relaxed">
                            Cloud infrastructure specialist focused on making DevOps accessible to all developers.
                        </p>
                        <div class="flex gap-2">
                            <div class="inline-flex items-center px-3 py-1 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs rounded-full">DevOps</div>
                            <div class="inline-flex items-center px-3 py-1 bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 text-xs rounded-full">Cloud</div>
                        </div>
                        <button class="mt-4 w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 dark:bg-teal-600 dark:hover:bg-teal-500 text-white font-medium rounded-lg transition-colors text-sm">
                            View Profile
                        </button>
                    </div>
                </div>

                <!-- Writer Card 3 -->
                <div class="group relative bg-white dark:bg-gray-800/50 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-cyan-500/50 dark:hover:border-cyan-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-cyan-500/10">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-cyan-500 to-blue-500"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <div class="w-16 h-16 mb-4 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-full flex items-center justify-center text-2xl font-bold text-white">
                                    MT
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Michael Torres</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">AI/ML Expert</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-cyan-600 dark:text-cyan-400">156</div>
                                <p class="text-xs text-gray-500">Articles</p>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 leading-relaxed">
                            Machine learning enthusiast sharing practical AI insights and helping developers leverage AI in their projects.
                        </p>
                        <div class="flex gap-2">
                            <div class="inline-flex items-center px-3 py-1 bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 text-xs rounded-full">AI/ML</div>
                            <div class="inline-flex items-center px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 text-xs rounded-full">Python</div>
                        </div>
                        <button class="mt-4 w-full px-4 py-2 bg-cyan-600 hover:bg-cyan-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 text-white font-medium rounded-lg transition-colors text-sm">
                            View Profile
                        </button>
                    </div>
                </div>

                <!-- Writer Card 4 -->
                <div class="group relative bg-white dark:bg-gray-800/50 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-emerald-500/50 dark:hover:border-emerald-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-emerald-500/10">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-green-500 to-emerald-500"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <div class="w-16 h-16 mb-4 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center text-2xl font-bold text-white">
                                    ER
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Emma Rodriguez</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Frontend Architect</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">87</div>
                                <p class="text-xs text-gray-500">Articles</p>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 leading-relaxed">
                            Design-focused developer creating beautiful and performant user experiences with modern frontend technologies.
                        </p>
                        <div class="flex gap-2">
                            <div class="inline-flex items-center px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs rounded-full">React</div>
                            <div class="inline-flex items-center px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs rounded-full">Design</div>
                        </div>
                        <button class="mt-4 w-full px-4 py-2 bg-emerald-600 hover:bg-emerald-700 dark:bg-emerald-600 dark:hover:bg-emerald-500 text-white font-medium rounded-lg transition-colors text-sm">
                            View Profile
                        </button>
                    </div>
                </div>

                <!-- Writer Card 5 -->
                <div class="group relative bg-white dark:bg-gray-800/50 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-teal-500/50 dark:hover:border-teal-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-teal-500/10">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-teal-500 to-emerald-500"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <div class="w-16 h-16 mb-4 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-full flex items-center justify-center text-2xl font-bold text-white">
                                    DK
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">David Kim</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Security Expert</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-teal-600 dark:text-teal-400">112</div>
                                <p class="text-xs text-gray-500">Articles</p>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 leading-relaxed">
                            Security advocate dedicated to educating developers about secure coding practices and threat prevention.
                        </p>
                        <div class="flex gap-2">
                            <div class="inline-flex items-center px-3 py-1 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs rounded-full">Security</div>
                            <div class="inline-flex items-center px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 text-xs rounded-full">Best Practices</div>
                        </div>
                        <button class="mt-4 w-full px-4 py-2 bg-teal-600 hover:bg-teal-700 dark:bg-teal-600 dark:hover:bg-teal-500 text-white font-medium rounded-lg transition-colors text-sm">
                            View Profile
                        </button>
                    </div>
                </div>

                <!-- Writer Card 6 -->
                <div class="group relative bg-white dark:bg-gray-800/50 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-cyan-500/50 dark:hover:border-cyan-500/50 transition-all duration-300 hover:shadow-lg dark:hover:shadow-cyan-500/10">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-cyan-500 to-teal-500"></div>
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <div class="w-16 h-16 mb-4 bg-gradient-to-br from-cyan-400 to-teal-500 rounded-full flex items-center justify-center text-2xl font-bold text-white">
                                    NS
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Nina Silva</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Mobile Developer</p>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-cyan-600 dark:text-cyan-400">76</div>
                                <p class="text-xs text-gray-500">Articles</p>
                            </div>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 leading-relaxed">
                            Cross-platform mobile development expert sharing insights on building scalable and efficient mobile apps.
                        </p>
                        <div class="flex gap-2">
                            <div class="inline-flex items-center px-3 py-1 bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-400 text-xs rounded-full">Flutter</div>
                            <div class="inline-flex items-center px-3 py-1 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-400 text-xs rounded-full">Mobile</div>
                        </div>
                        <button class="mt-4 w-full px-4 py-2 bg-cyan-600 hover:bg-cyan-700 dark:bg-cyan-600 dark:hover:bg-cyan-500 text-white font-medium rounded-lg transition-colors text-sm">
                            View Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-700 dark:to-teal-700 rounded-xl p-8 text-center">
                <h2 class="text-2xl font-bold text-white mb-4">Want to Share Your Knowledge?</h2>
                <p class="text-emerald-100 mb-6 max-w-2xl mx-auto">
                    Join our community of writers and share your expertise with developers worldwide. Start writing today!
                </p>
                <a href="{{ route('posts.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-emerald-600 font-medium rounded-lg hover:bg-emerald-50 transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Write Your First Post
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
