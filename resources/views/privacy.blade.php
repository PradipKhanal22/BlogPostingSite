<x-app-layout>
    <!-- Hero Section -->
    <div class="relative w-full bg-gradient-to-br from-indigo-600 via-indigo-500 to-violet-600 dark:from-indigo-800 dark:via-indigo-700 dark:to-violet-800 overflow-hidden">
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
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium text-white">Your Privacy, Our Priority</span>
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight leading-tight">
                        Your Privacy <span class="text-indigo-200">Matters</span>
                    </h1>
                    <p class="text-lg text-indigo-100 mb-8 leading-relaxed max-w-lg">
                        We're committed to protecting your personal data and being transparent about how we use it. Your trust is our foundation.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#content" class="inline-flex items-center justify-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-indigo-50 transition-colors duration-200">
                            Read Full Policy
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-colors duration-200">
                            Back Home
                        </a>
                    </div>
                </div>

                <!-- Right Visual -->
                <div class="hidden lg:flex justify-center items-center">
                    <div class="relative w-64 h-64">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-white/5 rounded-3xl transform rotate-45 blur-2xl"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-full h-full text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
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

        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-12" id="content">
                <div class="inline-block mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                        </svg>
                        Policy Details
                    </span>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-3 tracking-tight">
                    Complete Privacy Policy
                </h2>
                <p class="text-gray-600 dark:text-gray-400">
                    Last updated: {{ now()->format('F j, Y') }}
                </p>
            </div>

            <!-- Content -->
            <div class="prose prose-invert max-w-none">
                <div class="space-y-8">
                    <!-- Introduction -->
                    <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-indigo-500/50 dark:hover:border-indigo-500/50 transition-colors duration-300">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                            <span class="w-10 h-10 flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg">1</span>
                            Introduction
                        </h2>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            BugBusterBlog ("we," "us," "our," or "Company") operates the website. This page informs you of our policies regarding the collection, use, and disclosure of personal data when you use our Service and the choices you have associated with that data.
                        </p>
                    </section>

                    <!-- Information Collection -->
                    <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-indigo-500/50 dark:hover:border-indigo-500/50 transition-colors duration-300">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                            <span class="w-10 h-10 flex items-center justify-center bg-violet-100 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400 rounded-lg">2</span>
                            Information Collection and Use
                        </h2>
                        <div class="space-y-4">
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Personal Data</h3>
                                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                    While using our Service, we may ask you to provide us with certain personally identifiable information that can be used to contact or identify you ("Personal Data"). This may include, but is not limited to:
                                </p>
                                <ul class="mt-3 space-y-2 ml-4">
                                    <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                        <span class="text-indigo-500 mt-1">•</span>
                                        <span>Email address</span>
                                    </li>
                                    <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                        <span class="text-indigo-500 mt-1">•</span>
                                        <span>First name and last name</span>
                                    </li>
                                    <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                        <span class="text-indigo-500 mt-1">•</span>
                                        <span>Profile information and picture</span>
                                    </li>
                                    <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                        <span class="text-indigo-500 mt-1">•</span>
                                        <span>Cookies and usage data</span>
                                    </li>
                                </ul>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Usage Data</h3>
                                <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                                    We may also collect information on how the Service is accessed and used ("Usage Data"). This may include information such as your computer's Internet Protocol address (e.g., IP address), browser type, browser version, the pages you visit, and other diagnostic data.
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Use of Data -->
                    <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-indigo-500/50 dark:hover:border-indigo-500/50 transition-colors duration-300">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                            <span class="w-10 h-10 flex items-center justify-center bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-lg">3</span>
                            Use of Data
                        </h2>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-4">
                            BugBusterBlog uses the collected data for various purposes:
                        </p>
                        <ul class="space-y-2 ml-4">
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-violet-500 mt-1">✓</span>
                                <span>To provide and maintain the Service</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-violet-500 mt-1">✓</span>
                                <span>To notify you about changes to our Service</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-violet-500 mt-1">✓</span>
                                <span>To allow you to participate in interactive features</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-violet-500 mt-1">✓</span>
                                <span>To provide customer care and support</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-violet-500 mt-1">✓</span>
                                <span>To gather analysis or valuable information for service improvement</span>
                            </li>
                        </ul>
                    </section>

                    <!-- Security -->
                    <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-indigo-500/50 dark:hover:border-indigo-500/50 transition-colors duration-300">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                            <span class="w-10 h-10 flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg">4</span>
                            Security of Data
                        </h2>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            The security of your data is important to us but remember that no method of transmission over the Internet or method of electronic storage is 100% secure. While we strive to use commercially acceptable means to protect your Personal Data, we cannot guarantee its absolute security.
                        </p>
                    </section>

                    <!-- Changes -->
                    <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-indigo-500/50 dark:hover:border-indigo-500/50 transition-colors duration-300">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                            <span class="w-10 h-10 flex items-center justify-center bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-lg">5</span>
                            Changes to This Privacy Policy
                        </h2>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            We may update our Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last updated" date at the top of this Privacy Policy. You are advised to review this Privacy Policy periodically for any changes.
                        </p>
                    </section>

                    <!-- Contact -->
                    <section class="bg-gradient-to-br from-indigo-50 dark:from-indigo-900/20 to-violet-50 dark:to-violet-900/20 rounded-xl p-6 lg:p-8 border border-indigo-200 dark:border-indigo-800">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                            <span class="w-10 h-10 flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg">6</span>
                            Contact Us
                        </h2>
                        <p class="text-gray-700 dark:text-gray-300 mb-4">
                            If you have any questions about this Privacy Policy, please contact us at:
                        </p>
                        <div class="flex flex-col gap-3">
                            <a href="mailto:hello@blogsite.com" class="inline-flex items-center gap-2 text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 transition font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                hello@blogsite.com
                            </a>
                        </div>
                    </section>
                </div>
            </div>

            <!-- CTA Back -->
            <div class="mt-12 flex justify-center gap-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-600 dark:hover:bg-indigo-500 text-white font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
