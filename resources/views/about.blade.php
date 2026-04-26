<x-app-layout>
    <div class="bg-white">
        <!-- Hero Section with Parallax Effect -->
        <div class="relative py-32 bg-gradient-to-br from-indigo-900 via-indigo-800 to-purple-900 overflow-hidden">
            <!-- Animated Background Elements -->
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-0 left-0 w-72 h-72 bg-purple-500 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
                <div class="absolute top-0 right-0 w-72 h-72 bg-indigo-500 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
                <div class="absolute bottom-0 left-1/2 w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-4000"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 mb-8">
                        <span class="text-indigo-200 text-sm font-medium">✨ Welcome to Our Story</span>
                    </div>
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight text-white mb-6 animate-fade-in-up">
                        Sharing Ideas that <span class="bg-gradient-to-r from-indigo-400 to-purple-400 bg-clip-text text-transparent">Matter</span>
                    </h1>
                    <p class="mt-6 max-w-2xl mx-auto text-xl text-indigo-100 leading-relaxed animate-fade-in-up animation-delay-300">
                        We believe in the power of words to inspire, educate, and connect people across the globe.
                    </p>
                    <div class="mt-10 flex justify-center gap-4 animate-fade-in-up animation-delay-600">
                        <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl hover:bg-indigo-50 transition-all transform hover:scale-105 shadow-lg">
                            Join Our Community
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a href="#mission" class="inline-flex items-center px-6 py-3 border border-white/30 text-white font-semibold rounded-xl hover:bg-white/10 transition-all">
                            Learn More
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
                <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center">
                    <div class="w-1 h-3 bg-white/50 rounded-full mt-2 animate-scroll"></div>
                </div>
            </div>
        </div>

        <!-- Mission Section with Modern Layout -->
        <div id="mission" class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-medium">
                        🎯 Our Purpose
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
                        Our Mission
                    </h2>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        Founded in 2024, our platform was built with a simple goal: to provide a premium space for thinkers, creators, and professionals to share their insights with a global audience.
                    </p>
                    <div class="space-y-6">
                        <div class="group flex items-start gap-4 p-4 rounded-2xl hover:bg-gray-50 transition-all">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center font-bold text-lg group-hover:scale-110 transition-transform">1</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg mb-1">Quality Content</h4>
                                <p class="text-gray-600">We prioritize depth and accuracy in every piece we publish.</p>
                            </div>
                        </div>
                        <div class="group flex items-start gap-4 p-4 rounded-2xl hover:bg-gray-50 transition-all">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center font-bold text-lg group-hover:scale-110 transition-transform">2</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg mb-1">Community First</h4>
                                <p class="text-gray-600">Building a supportive environment for writers and readers alike.</p>
                            </div>
                        </div>
                        <div class="group flex items-start gap-4 p-4 rounded-2xl hover:bg-gray-50 transition-all">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center font-bold text-lg group-hover:scale-110 transition-transform">3</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg mb-1">Innovative Learning</h4>
                                <p class="text-gray-600">Staying ahead of trends to bring you the freshest perspectives.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-12 lg:mt-0 relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl opacity-20 blur-xl"></div>
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Our Team" class="relative rounded-3xl shadow-2xl transform hover:scale-105 transition-all duration-500 hover:shadow-3xl">
                </div>
            </div>
        </div>

        <!-- Our Story Section with Timeline -->
        <div class="py-24 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl mx-auto text-center mb-12">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-medium mb-6">
                        📖 Our Journey
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">Our Story</h2>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        It all started in a small coffee shop with a shared frustration: the lack of a truly community-focused platform for developer voices. We wanted more than just a place to host code; we wanted a place to share the stories *behind* the code.
                    </p>
                </div>
                
                <!-- Timeline -->
                <div class="max-w-3xl mx-auto">
                    <div class="relative">
                        <div class="absolute left-1/2 transform -translate-x-px h-full w-0.5 bg-gradient-to-b from-indigo-500 to-purple-600"></div>
                        <div class="space-y-12">
                            <div class="relative flex justify-between items-center group">
                                <div class="w-5/12 text-right pr-8">
                                    <div class="text-indigo-600 font-bold">2024</div>
                                    <h4 class="font-bold text-gray-900">The Beginning</h4>
                                    <p class="text-gray-600 text-sm">Founded with a vision to democratize knowledge sharing</p>
                                </div>
                                <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-indigo-600 rounded-full border-4 border-white shadow-lg"></div>
                                <div class="w-5/12 pl-8"></div>
                            </div>
                            <div class="relative flex justify-between items-center group">
                                <div class="w-5/12 text-right pr-8"></div>
                                <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-purple-600 rounded-full border-4 border-white shadow-lg"></div>
                                <div class="w-5/12 pl-8">
                                    <div class="text-purple-600 font-bold">2025</div>
                                    <h4 class="font-bold text-gray-900">Global Growth</h4>
                                    <p class="text-gray-600 text-sm">Reached thousands of developers worldwide</p>
                                </div>
                            </div>
                            <div class="relative flex justify-between items-center group">
                                <div class="w-5/12 text-right pr-8">
                                    <div class="text-indigo-600 font-bold">2026</div>
                                    <h4 class="font-bold text-gray-900">Today & Beyond</h4>
                                    <p class="text-gray-600 text-sm">Thriving ecosystem of knowledge sharing</p>
                                </div>
                                <div class="absolute left-1/2 transform -translate-x-1/2 w-4 h-4 bg-indigo-600 rounded-full border-4 border-white shadow-lg"></div>
                                <div class="w-5/12 pl-8"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Section with Counters -->
        <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-700 py-24 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="w-full h-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <circle cx="0" cy="0" r="40" />
                    <circle cx="100" cy="100" r="40" />
                </svg>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div class="group transform hover:scale-105 transition-all">
                        <div class="text-5xl font-extrabold text-white mb-3">{{ number_format($stats['readers']) }}+</div>
                        <div class="text-indigo-100 font-medium text-lg">Total Reads</div>
                        <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-24 transition-all"></div>
                    </div>
                    <div class="group transform hover:scale-105 transition-all">
                        <div class="text-5xl font-extrabold text-white mb-3">{{ number_format($stats['writers']) }}</div>
                        <div class="text-indigo-100 font-medium text-lg">Expert Writers</div>
                        <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-24 transition-all"></div>
                    </div>
                    <div class="group transform hover:scale-105 transition-all">
                        <div class="text-5xl font-extrabold text-white mb-3">{{ number_format($stats['categories']) }}</div>
                        <div class="text-indigo-100 font-medium text-lg">Topics</div>
                        <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-24 transition-all"></div>
                    </div>
                    <div class="group transform hover:scale-105 transition-all">
                        <div class="text-5xl font-extrabold text-white mb-3">{{ number_format($stats['posts']) }}</div>
                        <div class="text-indigo-100 font-medium text-lg">Published Articles</div>
                        <div class="w-12 h-0.5 bg-white/30 mx-auto mt-3 group-hover:w-24 transition-all"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section with Cards -->
        <div class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-medium mb-4">
                        💎 Core Values
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">What We Stand For</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">The core values that drive every decision we make.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="group relative p-8 rounded-2xl bg-white border border-gray-100 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl opacity-0 group-hover:opacity-10 transition-opacity"></div>
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-white mb-6 transform group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-gray-900">Open Knowledge</h3>
                        <p class="text-gray-600 leading-relaxed">We believe information should be free and accessible. Our platform is built on the principle of open-source wisdom.</p>
                    </div>
                    <div class="group relative p-8 rounded-2xl bg-white border border-gray-100 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl opacity-0 group-hover:opacity-10 transition-opacity"></div>
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center text-white mb-6 transform group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-gray-900">Inclusivity</h3>
                        <p class="text-gray-600 leading-relaxed">From juniors to seniors, everyone's voice matters. We foster a community where curiosity is celebrated and ego is checked at the door.</p>
                    </div>
                    <div class="group relative p-8 rounded-2xl bg-white border border-gray-100 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-2xl opacity-0 group-hover:opacity-10 transition-opacity"></div>
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-2xl flex items-center justify-center text-white mb-6 transform group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <h3 class="text-2xl font-bold mb-4 text-gray-900">Innovation</h3>
                        <p class="text-gray-600 leading-relaxed">We're constantly pushing the boundaries of what a blogging platform can be, leveraging the latest tech to improve your experience.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- The Team Section with Modern Cards -->
        <div class="py-24 bg-gradient-to-b from-gray-900 to-gray-800 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-white text-sm font-medium mb-4">
                        👥 Amazing People
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold mb-4">Meet our Team</h2>
                    <p class="text-xl text-indigo-300 max-w-2xl mx-auto">The passionate people behind the platform.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($admins as $admin)
                    <div class="group text-center">
                        <div class="relative inline-block mb-6">
                            <div class="absolute inset-0 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity blur-xl"></div>
                            <img src="{{ $admin->profile_image ? asset('storage/' . $admin->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($admin->name).'&size=200&background=4F46E5&color=fff' }}" alt="{{ $admin->name }}" class="relative w-40 h-40 rounded-full border-4 border-indigo-500 shadow-xl transition-all duration-300 group-hover:scale-110 group-hover:border-purple-500 object-cover">
                        </div>
                        <h3 class="text-xl font-bold mb-1">{{ $admin->name }}</h3>
                        <p class="text-indigo-400 font-medium mb-3">{{ ucfirst($admin->role) }}</p>
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 text-sm">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <span class="text-gray-400 text-sm">Joined {{ $admin->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Join Us CTA with Modern Design -->
        <div class="relative py-28 bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-700 overflow-hidden">
            <div class="absolute inset-0">
                <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full filter blur-3xl"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-400/20 rounded-full filter blur-3xl"></div>
            </div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm text-white text-sm font-medium mb-6">
                    🚀 Join Our Movement
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Ready to share your story?</h2>
                <p class="mt-4 text-xl text-indigo-100 max-w-2xl mx-auto mb-10">Join thousands of writers and readers who are already part of our growing community.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-bold rounded-xl text-indigo-600 bg-white hover:bg-indigo-50 shadow-xl transition-all transform hover:-translate-y-1 hover:shadow-2xl">
                        Get Started Now
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="#" class="inline-flex items-center justify-center px-8 py-4 border border-white/30 text-white font-bold rounded-xl hover:bg-white/10 transition-all">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Add custom CSS for animations -->
    <style>
        @keyframes blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scroll {
            0% { transform: translateY(0); opacity: 1; }
            100% { transform: translateY(15px); opacity: 0; }
        }
        
        .animate-blob {
            animation: blob 7s infinite;
        }
        
        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out forwards;
        }
        
        .animate-scroll {
            animation: scroll 2s infinite;
        }
        
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        
        .animation-delay-300 {
            animation-delay: 0.3s;
        }
        
        .animation-delay-600 {
            animation-delay: 0.6s;
        }
        
        .shadow-3xl {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
</x-app-layout>