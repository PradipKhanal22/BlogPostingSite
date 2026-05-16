<x-app-layout>
    <!-- Hero Section - Enhanced Sitemap -->
    <div class="relative w-full bg-gradient-to-br from-blue-600 via-cyan-500 to-indigo-500 dark:from-blue-800 dark:via-cyan-700 dark:to-indigo-800 overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-1/2 left-1/4 w-96 h-96 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1000ms;"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff15_1px,transparent_1px)] [background-size:50px_50px] opacity-30"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 mb-6">
                        <svg class="w-5 h-5 text-white mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium text-white">Complete Navigation Guide</span>
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-bold text-white mb-6 tracking-tight leading-tight">
                        Site <span class="bg-gradient-to-r from-cyan-200 to-blue-200 bg-clip-text text-transparent">Sitemap</span>
                    </h1>
                    <p class="text-xl text-blue-100 mb-8 leading-relaxed max-w-lg">
                        Your comprehensive guide to every corner of BugBusterBlog. Find blog posts, legal documents, account settings, and more.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#main-sections" class="inline-flex items-center justify-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-lg">
                            Explore Sections
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 border border-white/30 text-white font-semibold rounded-xl hover:bg-white/10 transition-all duration-200 backdrop-blur-sm">
                            Back to Home
                        </a>
                    </div>

                    <!-- Search shortcut -->
                    <div class="mt-8 flex items-center gap-4 text-sm text-blue-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Looking for something specific?
                        </div>
                        <a href="#" class="hover:text-white transition-colors underline decoration-white/30">Try search</a>
                    </div>
                </div>

                <!-- Right Visual - Sitemap Tree Icon -->
                <div class="hidden lg:flex justify-center items-center">
                    <div class="relative w-72 h-72">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-white/5 rounded-3xl transform rotate-12 blur-2xl"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="relative">
                                <svg class="w-56 h-56 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M10 7h4M7 10v4M17 10v4M10 17h4" />
                                </svg>
                                <div class="absolute -top-8 -right-8 w-16 h-16 bg-white/20 rounded-full blur-xl"></div>
                                <div class="absolute -bottom-8 -left-8 w-20 h-20 bg-cyan-300/20 rounded-full blur-xl"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="relative bg-gray-50 dark:bg-gray-950 py-16 lg:py-24">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(#1f2937_0.8px,transparent_1px)] [background-size:40px_40px] opacity-0 dark:opacity-30"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-12 text-center" id="main-sections">
                <div class="inline-block mb-4">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-medium bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 3a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V5a2 2 0 00-2-2H5zm0 2h10v7H5V5z" clip-rule="evenodd" />
                        </svg>
                        20+ Pages & Routes
                    </span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4 tracking-tight">
                    Everything at Your Fingertips
                </h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Navigate through our complete website structure. Each section is organized to help you find exactly what you're looking for.
                </p>

                <!-- Quick filter pills -->
                <div class="flex flex-wrap justify-center gap-2 mt-6">
                    <button class="filter-btn active px-4 py-2 rounded-full text-sm font-medium bg-blue-600 text-white shadow-sm" data-filter="all">All</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 transition" data-filter="main">Main</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 transition" data-filter="blog">Blog</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 transition" data-filter="account">Account</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600 transition" data-filter="legal">Legal</button>
                </div>
            </div>

            <!-- Main Navigation Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                <!-- Main Pages Section -->
                <div class="sitemap-card bg-white dark:bg-gray-900/50 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-300 shadow-sm hover:shadow-md" data-category="main">
                    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100 dark:border-gray-800">
                        <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 11l4-2m-9-10L9 5m0 0L5 9m4-4l7-4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Main Pages</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Core website navigation</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('home') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400">Homepage</span>
                                </div>
                                <span class="text-xs text-gray-400">/</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400">About Us</span>
                                </div>
                                <span class="text-xs text-gray-400">/about</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400">Contact Us</span>
                                </div>
                                <span class="text-xs text-gray-400">/contact</span>
                            </a>
                        </li>
                    </ul>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                            <span>3 core pages</span>
                        </div>
                    </div>
                </div>

                <!-- Blog Content Section -->
                <div class="sitemap-card bg-white dark:bg-gray-900/50 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 hover:border-violet-300 dark:hover:border-violet-700 transition-all duration-300 shadow-sm hover:shadow-md" data-category="blog">
                    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100 dark:border-gray-800">
                        <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-violet-500 to-purple-500 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747S17.5 6.253 12 6.253z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Blog & Content</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Articles, posts, and categories</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('posts.index') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-violet-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-violet-600 dark:group-hover:text-violet-400">All Blog Posts</span>
                                </div>
                                <span class="text-xs text-gray-400">/posts</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('posts.create') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-violet-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-violet-600 dark:group-hover:text-violet-400">Create New Post</span>
                                </div>
                                <span class="text-xs text-gray-400">/posts/create</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('categories.index') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-violet-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-violet-600 dark:group-hover:text-violet-400">Categories</span>
                                </div>
                                <span class="text-xs text-gray-400">/categories</span>
                            </a>
                        </li>
                    </ul>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span class="w-1.5 h-1.5 bg-violet-500 rounded-full"></span>
                            <span>Dynamic content with pagination</span>
                        </div>
                    </div>
                </div>

                <!-- Account Section -->
                <div class="sitemap-card bg-white dark:bg-gray-900/50 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 hover:border-purple-300 dark:hover:border-purple-700 transition-all duration-300 shadow-sm hover:shadow-md" data-category="account">
                    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100 dark:border-gray-800">
                        <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Account Management</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Profile, authentication, and settings</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        @auth
                            <li>
                                <a href="{{ route('profile.edit') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-gray-400 group-hover:text-purple-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="text-gray-700 dark:text-gray-300 group-hover:text-purple-600 dark:group-hover:text-purple-400">Profile Settings</span>
                                    </div>
                                    <span class="text-xs text-gray-400">/profile</span>
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="group flex items-center justify-between w-full py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors text-left">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span class="text-gray-700 dark:text-gray-300 group-hover:text-red-600">Sign Out</span>
                                        </div>
                                        <span class="text-xs text-gray-400">/logout</span>
                                    </button>
                                </form>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('login') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-gray-400 group-hover:text-purple-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                        </svg>
                                        <span class="text-gray-700 dark:text-gray-300 group-hover:text-purple-600 dark:group-hover:text-purple-400">Login</span>
                                    </div>
                                    <span class="text-xs text-gray-400">/login</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('register') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-4 h-4 text-gray-400 group-hover:text-purple-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                        </svg>
                                        <span class="text-gray-700 dark:text-gray-300 group-hover:text-purple-600 dark:group-hover:text-purple-400">Register</span>
                                    </div>
                                    <span class="text-xs text-gray-400">/register</span>
                                </a>
                            </li>
                        @endauth
                    </ul>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span class="w-1.5 h-1.5 bg-purple-500 rounded-full"></span>
                            <span>Authentication & user management</span>
                        </div>
                    </div>
                </div>

                <!-- Legal Section -->
                <div class="sitemap-card bg-white dark:bg-gray-900/50 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 hover:border-green-300 dark:hover:border-green-700 transition-all duration-300 shadow-sm hover:shadow-md" data-category="legal">
                    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100 dark:border-gray-800">
                        <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Legal & Compliance</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Policies, terms, and disclosures</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('privacy') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-green-600 dark:group-hover:text-green-400">Privacy Policy</span>
                                </div>
                                <span class="text-xs text-gray-400">/privacy</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-green-600 dark:group-hover:text-green-400">Terms of Service</span>
                                </div>
                                <span class="text-xs text-gray-400">/terms</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sitemap') }}" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-green-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-green-600 dark:group-hover:text-green-400">Sitemap (You are here)</span>
                                </div>
                                <span class="text-xs text-gray-400">/sitemap</span>
                            </a>
                        </li>
                    </ul>
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                            <span>GDPR & CCPA compliant</span>
                        </div>
                    </div>
                </div>

                <!-- Additional Features Section (New) -->
                <div class="sitemap-card bg-white dark:bg-gray-900/50 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 hover:border-orange-300 dark:hover:border-orange-700 transition-all duration-300 shadow-sm hover:shadow-md" data-category="main">
                    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100 dark:border-gray-800">
                        <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Interactive Features</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Search, comments, and social</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li>
                            <div class="flex items-center justify-between py-2 px-3 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300">Search (available in navbar)</span>
                                </div>
                                <span class="text-xs text-gray-400">Global</span>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center justify-between py-2 px-3 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300">Comments on posts</span>
                                </div>
                                <span class="text-xs text-gray-400">Post-specific</span>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center justify-between py-2 px-3 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300">Social sharing</span>
                                </div>
                                <span class="text-xs text-gray-400">Available</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Developer / API Section -->
                <div class="sitemap-card bg-white dark:bg-gray-900/50 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 hover:border-cyan-300 dark:hover:border-cyan-700 transition-all duration-300 shadow-sm hover:shadow-md" data-category="main">
                    <div class="flex items-center gap-3 mb-5 pb-3 border-b border-gray-100 dark:border-gray-800">
                        <div class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-cyan-500 to-teal-500 rounded-xl shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Resources</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Help, documentation, and support</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li>
                            <a href="#" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-cyan-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-cyan-600 dark:group-hover:text-cyan-400">Help Center</span>
                                </div>
                                <span class="text-xs text-gray-400">Coming soon</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="group flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-cyan-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="text-gray-700 dark:text-gray-300 group-hover:text-cyan-600 dark:group-hover:text-cyan-400">Documentation</span>
                                </div>
                                <span class="text-xs text-gray-400">/docs</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Quick Stats Dashboard -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
                <div class="bg-white dark:bg-gray-900/50 rounded-xl p-4 text-center border border-gray-200 dark:border-gray-800">
                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">6</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Main Sections</div>
                </div>
                <div class="bg-white dark:bg-gray-900/50 rounded-xl p-4 text-center border border-gray-200 dark:border-gray-800">
                    <div class="text-2xl font-bold text-violet-600 dark:text-violet-400">12+</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Static Pages</div>
                </div>
                <div class="bg-white dark:bg-gray-900/50 rounded-xl p-4 text-center border border-gray-200 dark:border-gray-800">
                    <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">∞</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Dynamic Posts</div>
                </div>
                <div class="bg-white dark:bg-gray-900/50 rounded-xl p-4 text-center border border-gray-200 dark:border-gray-800">
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">100%</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">Accessible</div>
                </div>
            </div>

            <!-- Site Structure Diagram -->
            <div class="bg-white dark:bg-gray-900/50 rounded-2xl p-6 border border-gray-200 dark:border-gray-800 mb-12">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    Site Architecture Overview
                </h3>
                <div class="overflow-x-auto">
                    <div class="text-xs font-mono text-gray-600 dark:text-gray-400 whitespace-nowrap p-4 bg-gray-100 dark:bg-gray-800/50 rounded-xl">
                        <div class="mb-2">📁 BugBusterBlog/</div>
                        <div class="ml-4 mb-1">├── 📄 Homepage (/)</div>
                        <div class="ml-4 mb-1">├── 📁 Blog (/posts)</div>
                        <div class="ml-8 mb-1">│   ├── 📄 All posts (/posts)</div>
                        <div class="ml-8 mb-1">│   ├── ✏️ Create post (/posts/create)</div>
                        <div class="ml-8 mb-1">│   └── 📁 Categories (/categories)</div>
                        <div class="ml-4 mb-1">├── 👤 Account</div>
                        <div class="ml-8 mb-1">│   ├── 🔐 Login (/login)</div>
                        <div class="ml-8 mb-1">│   ├── 📝 Register (/register)</div>
                        <div class="ml-8 mb-1">│   └── ⚙️ Profile (/profile)</div>
                        <div class="ml-4 mb-1">├── ⚖️ Legal</div>
                        <div class="ml-8 mb-1">│   ├── 🔒 Privacy (/privacy)</div>
                        <div class="ml-8 mb-1">│   └── 📜 Terms (/terms)</div>
                        <div class="ml-4 mb-1">├── ℹ️ About (/about)</div>
                        <div class="ml-4 mb-1">└── 📞 Contact (/contact)</div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-700 dark:to-indigo-700 rounded-2xl p-10 text-center shadow-xl">
                <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Can't Find What You're Looking For?</h2>
                <p class="text-blue-100 mb-6 max-w-2xl mx-auto">
                    Our support team is ready to help you navigate the site or answer any questions about BugBusterBlog.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-white text-blue-600 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-200 shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Contact Support
                    </a>
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition-all duration-200">
                        Return to Home
                    </a>
                </div>
            </div>

            <!-- Footer note -->
            <div class="mt-12 text-center text-xs text-gray-400 border-t border-gray-200 dark:border-gray-800 pt-8">
                <p>BugBusterBlog — Complete site navigation. All routes are actively maintained and updated.</p>
                <p class="mt-1">Last sitemap generation: {{ now()->format('F j, Y') }}</p>
            </div>
        </div>
    </div>

    <style>
        .sitemap-card {
            transition: all 0.2s ease;
        }
        .filter-btn {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-btn.active {
            background-color: #2563eb;
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        html {
            scroll-behavior: smooth;
        }
        :focus-visible {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
            border-radius: 8px;
        }
    </style>

    <script>
        // Filter functionality for sitemap cards
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.sitemap-card');

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    // Update active state
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    const filter = button.getAttribute('data-filter');

                    cards.forEach(card => {
                        if (filter === 'all' || card.getAttribute('data-category') === filter) {
                            card.style.display = 'block';
                            card.style.animation = 'fadeIn 0.3s ease';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</x-app-layout>
