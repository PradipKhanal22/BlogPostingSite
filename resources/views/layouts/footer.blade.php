<footer class="bg-gray-950 pt-20 pb-12 border-t border-gray-900 relative overflow-hidden">
    <!-- Subtle background pattern -->
    <div class="absolute inset-0 bg-[radial-gradient(#1f2937_0.8px,transparent_1px)] [background-size:40px_40px] opacity-30"></div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-x-8 gap-y-16">

            <!-- Brand Column -->
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3 mb-6 group">
                    <div class="w-10 h-10 flex items-center justify-center bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl shadow-inner group-hover:rotate-12 transition-transform duration-300">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-3xl tracking-tighter text-white">
                        BugBuster<span class="text-indigo-500">Blog</span>
                    </span>
                </a>

                <p class="text-gray-400 max-w-md leading-relaxed text-[15px]">
                    A modern platform where developers and tech creators share high-quality insights,
                    tutorials, and stories with the global community.
                </p>

                <!-- Social Links -->
                <div class="flex gap-5 mt-10">
                    <a href="#" class="text-gray-400 hover:text-white transition-all hover:scale-110" aria-label="Twitter / X">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-all hover:scale-110" aria-label="GitHub">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"></path></svg>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-all hover:scale-110" aria-label="LinkedIn">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-1.337-.026-3.06-1.865-3.06-1.866 0-2.152 1.455-2.152 2.96v5.704h-3v-11h3v1.765c.418-.79 1.43-1.62 3.098-1.62 3.31 0 3.92 2.18 3.92 5.014v5.841z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="lg:col-span-2">
                <h3 class="text-xs font-semibold tracking-[0.125em] text-gray-400 uppercase mb-6">Platform</h3>
                <ul class="space-y-4 text-sm">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('posts.index') }}" class="text-gray-400 hover:text-white transition">Explore Blogs</a></li>
                    <li><a href="{{ route('categories.index') }}" class="text-gray-400 hover:text-white transition">Categories</a></li>
                    <li><a href="{{ route('posts.create') }}" class="text-gray-400 hover:text-white transition">Write a Post</a></li>
                </ul>
            </div>

            <!-- Community -->
            <div class="lg:col-span-2">
                <h3 class="text-xs font-semibold tracking-[0.125em] text-gray-400 uppercase mb-6">Community</h3>
                <ul class="space-y-4 text-sm">
                    <li><a href="{{ route('trending-topics') }}" class="text-gray-400 hover:text-white transition">Trending Topics</a></li>
                    <li><a href="{{ route('top-writers') }}" class="text-gray-400 hover:text-white transition">Top Writers</a></li>
                    <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            <!-- Legal & Contact -->
            <div class="lg:col-span-3">
                <h3 class="text-xs font-semibold tracking-[0.125em] text-gray-400 uppercase mb-6">Legal &amp; Contact</h3>
                <ul class="space-y-4 text-sm mb-8">
                    <li><a href="{{ route('privacy') }}" class="text-gray-400 hover:text-white transition">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="text-gray-400 hover:text-white transition">Terms of Service</a></li>
                    <li><a href="{{ route('sitemap') }}" class="text-gray-400 hover:text-white transition">Sitemap</a></li>
                </ul>

                <div class="text-sm text-gray-400">
                    <div class="flex items-center gap-3 mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="mailto:hello@blogsite.com" class="hover:text-white transition">hello@blogsite.com</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Kawasoti-09, Nawalpur, Gandaki Province, Nepal</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="mt-20 pt-8 border-t border-gray-900 flex flex-col md:flex-row justify-between items-center gap-6 text-sm">
            <p class="text-gray-500">
                &copy; {{ date('Y') }} {{ config('app.name', 'BlogSite') }}. All rights reserved.
            </p>

            <p class="text-gray-500 flex items-center gap-1.5">
                Idea Generation and Development
                in Kawasoti by
                <a href="https://github.com/PradipKhanal22" target="_blank" class="text-indigo-500 hover:text-indigo-700 underline">Pradip Khanal</a>
            </p>

            <div class="flex items-center gap-6 text-xs text-gray-500">
                <a href="#" class="hover:text-gray-400 transition">Privacy</a>
                <a href="#" class="hover:text-gray-400 transition">Terms</a>
                <a href="#" class="hover:text-gray-400 transition">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
