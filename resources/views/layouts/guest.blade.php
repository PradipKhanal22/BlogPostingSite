<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased flex flex-col min-h-screen bg-gray-50">
        @include('layouts.navigation')

        <div class="flex-grow flex flex-col md:flex-row bg-white">
            <!-- Left side: Image/Branding -->
            <div class="hidden md:flex md:w-1/2 bg-indigo-900 relative items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-800 to-violet-900 opacity-90"></div>
                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=2070&auto=format&fit=crop" class="absolute inset-0 object-cover w-full h-full mix-blend-overlay opacity-40" alt="Blog background">
                <div class="relative z-10 p-12 text-center text-white max-w-lg">
                    <h1 class="text-4xl font-extrabold mb-6">Join the Community</h1>
                    <p class="text-lg text-indigo-200">Share your stories, ideas, and expertise with readers around the world.</p>
                </div>
            </div>
            
            <!-- Right side: Form -->
            <div class="w-full md:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-gray-50">
                <div class="w-full max-w-md bg-white px-8 py-10 shadow-2xl rounded-3xl border border-gray-100 relative mt-8 md:mt-0">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    
                    <div class="mt-4 mb-8 text-center">
                        <h2 class="text-2xl font-bold text-gray-900">Welcome to BlogSite</h2>
                        <p class="text-sm text-gray-500 mt-1">Please enter your details to continue.</p>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>

        @include('layouts.footer')
        <x-toast />
    </body>
</html>
