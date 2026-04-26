<x-app-layout>
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen bg-gray-50 relative">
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
             class="fixed inset-y-0 left-0 z-50 w-64 transform bg-gray-900 transition duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
            <x-admin.sidebar />
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden h-screen">
            <!-- Mobile Header (Hamburger Menu) -->
            <header class="bg-white shadow-sm shrink-0 z-10 flex items-center justify-between px-4 sm:px-6 h-16">
                <!-- Left side -->
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-700 focus:outline-none p-2 -ml-2 rounded-md hover:bg-gray-100 transition">
                        <span class="sr-only">Open sidebar</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <a href="{{ route('home') }}" class="lg:hidden font-bold text-xl tracking-tight text-gray-900">Blog<span class="text-indigo-600">Site</span></a>
                </div>

                <!-- Right side (Notifications) -->
                <div class="flex items-center gap-4">
                    <x-admin.notifications />
                </div>
            </header>
            
            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
</x-app-layout>
