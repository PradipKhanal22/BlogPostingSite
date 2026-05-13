<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: false }"
      :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">

        <title>Admin — {{ config('app.name', 'BlogSite') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('styles')

        <style>
            [x-cloak] { display: none !important; }
            html { scroll-behavior: smooth; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50">

        <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden bg-gray-100">

            <!-- Mobile sidebar backdrop -->
            <div x-show="sidebarOpen"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-40 bg-gray-900/80 lg:hidden"
                 @click="sidebarOpen = false" x-cloak></div>

            <!-- Sidebar -->
            <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                 class="fixed inset-y-0 left-0 z-50 w-64 transform bg-gray-900 transition duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex-shrink-0">
                <x-admin.sidebar />
            </div>

            <!-- Main Column -->
            <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

                <!-- Top Bar -->
                <header class="bg-white shadow-sm flex-shrink-0 z-10 flex items-center justify-between px-4 sm:px-6 h-16">
                    <!-- Left: hamburger + logo (mobile) -->
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = true"
                                class="lg:hidden p-2 -ml-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100 transition focus:outline-none">
                            <span class="sr-only">Open sidebar</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <a href="{{ route('home') }}" class="lg:hidden font-bold text-xl tracking-tight text-gray-900">
                            Blog<span class="text-indigo-600">Site</span>
                        </a>
                    </div>

                    <!-- Right: Settings Cog + Notification Bell -->
                    <div class="flex items-center gap-2 sm:gap-3">
                        <!-- Settings / Profile -->
                        <a href="{{ route('profile.edit') }}"
                           class="w-10 h-10 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition focus:outline-none"
                           title="Profile Settings">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </a>

                        <!-- Notification Bell -->
                        <x-admin.notifications />
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Global Components -->
        <x-delete-modal />
        <x-toast />

        @stack('scripts')
    </body>
</html>
