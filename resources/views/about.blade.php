<x-app-layout>
    <div class="bg-white">
        <!-- Hero Section -->
        <div class="relative py-24 bg-indigo-900 overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <polygon points="0,100 100,0 100,100" />
                </svg>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center">
                    <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl mb-6">
                        Sharing Ideas that <span class="text-indigo-400">Matter</span>
                    </h1>
                    <p class="mt-6 max-w-2xl mx-auto text-xl text-indigo-100">
                        We believe in the power of words to inspire, educate, and connect people across the globe.
                    </p>
                </div>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mb-6">Our Mission</h2>
                    <p class="text-lg text-gray-500 mb-8 leading-relaxed">
                        Founded in 2024, our platform was built with a simple goal: to provide a premium space for thinkers, creators, and professionals to share their insights with a global audience.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">1</div>
                            <div>
                                <h4 class="font-bold text-gray-900">Quality Content</h4>
                                <p class="text-gray-500">We prioritize depth and accuracy in every piece we publish.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">2</div>
                            <div>
                                <h4 class="font-bold text-gray-900">Community First</h4>
                                <p class="text-gray-500">Building a supportive environment for writers and readers alike.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">3</div>
                            <div>
                                <h4 class="font-bold text-gray-900">Innovative Learning</h4>
                                <p class="text-gray-500">Staying ahead of trends to bring you the freshest perspectives.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-12 lg:mt-0">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Our Team" class="rounded-3xl shadow-2xl transform lg:rotate-3 hover:rotate-0 transition-transform duration-500">
                </div>
            </div>
        </div>

        <!-- Our Story Section -->
        <div class="py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-8">Our Story</h2>
                    <p class="text-xl text-gray-600 leading-relaxed mb-6">
                        It all started in a small coffee shop with a shared frustration: the lack of a truly community-focused platform for developer voices. We wanted more than just a place to host code; we wanted a place to share the stories *behind* the code.
                    </p>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        Today, BlogSite has grown into a vibrant ecosystem where thousands of developers from all over the world come to share their triumphs, their bugs, and their breakthroughs. We're not just a blog; we're a movement to democratize knowledge in tech.
                    </p>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-indigo-600 py-20 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <circle cx="0" cy="0" r="40" />
                    <circle cx="100" cy="100" r="40" />
                </svg>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div>
                        <div class="text-4xl font-extrabold text-white mb-2">{{ number_format($stats['readers']) }}+</div>
                        <div class="text-indigo-100 font-medium">Total Reads</div>
                    </div>
                    <div>
                        <div class="text-4xl font-extrabold text-white mb-2">{{ number_format($stats['writers']) }}</div>
                        <div class="text-indigo-100 font-medium">Expert Writers</div>
                    </div>
                    <div>
                        <div class="text-4xl font-extrabold text-white mb-2">{{ number_format($stats['categories']) }}</div>
                        <div class="text-indigo-100 font-medium">Topics</div>
                    </div>
                    <div>
                        <div class="text-4xl font-extrabold text-white mb-2">{{ number_format($stats['posts']) }}</div>
                        <div class="text-indigo-100 font-medium">Published Articles</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-extrabold text-gray-900">What We Stand For</h2>
                    <p class="mt-4 text-gray-500">The core values that drive every decision we make.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="p-8 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Open Knowledge</h3>
                        <p class="text-gray-600">We believe information should be free and accessible. Our platform is built on the principle of open-source wisdom.</p>
                    </div>
                    <div class="p-8 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Inclusivity</h3>
                        <p class="text-gray-600">From juniors to seniors, everyone's voice matters. We foster a community where curiosity is celebrated and ego is checked at the door.</p>
                    </div>
                    <div class="p-8 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Innovation</h3>
                        <p class="text-gray-600">We're constantly pushing the boundaries of what a blogging platform can be, leveraging the latest tech to improve your experience.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- The Team Section -->
        <div class="py-24 bg-gray-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-extrabold">Meet our Team</h2>
                    <p class="mt-4 text-indigo-300">The passionate people behind the platform.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                    @foreach($admins as $admin)
                    <div class="text-center group">
                        <div class="relative inline-block mb-6">
                            <img src="{{ $admin->profile_image ? asset('storage/' . $admin->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($admin->name).'&size=200&background=4F46E5&color=fff' }}" alt="{{ $admin->name }}" class="w-40 h-40 rounded-full border-4 border-indigo-500 shadow-xl transition transform group-hover:scale-105 object-cover">
                        </div>
                        <h3 class="text-xl font-bold">{{ $admin->name }}</h3>
                        <p class="text-indigo-400 font-medium mb-4">{{ ucfirst($admin->role) }}</p>
                        <p class="text-gray-400 italic text-sm">Joined {{ $admin->created_at->format('M Y') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Join Us CTA -->
        <div class="relative py-24 bg-indigo-600">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">Ready to share your story?</h2>
                <p class="mt-6 text-xl text-indigo-100">Join our growing community of writers and readers today.</p>
                <div class="mt-10">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-indigo-600 bg-white hover:bg-indigo-50 shadow-xl transition transform hover:-translate-y-1">
                        Get Started Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
