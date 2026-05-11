<x-app-layout>
    <!-- Hero Section -->
    <div class="relative w-full bg-gradient-to-br from-violet-600 via-purple-500 to-indigo-600 dark:from-violet-800 dark:via-purple-700 dark:to-indigo-800 overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-32 -right-32 w-64 h-64 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1000ms;"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Right Visual (Left for Terms) -->
                <div class="hidden lg:flex justify-center items-center">
                    <div class="relative w-64 h-64">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-white/5 rounded-3xl transform -rotate-45 blur-2xl"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-full h-full text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Left Content -->
                <div>
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 mb-6">
                        <svg class="w-5 h-5 text-white mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13.6915026,1.00091212 C13.4744554,0.646015105 13.1346885,0.415942515 12.7626282,0.415942515 L11.0151496,0.415942515 C10.8833242,0.415942515 10.7572261,0.500653425 10.7034701,0.627410414 L6.41856766,10.4695045 L5.38787018,8.14053565 C5.31389629,7.98037185 5.15945228,7.87386722 4.98849648,7.87386722 L1.24697827,7.87386722 C0.559388906,7.87386722 0.110949541,8.51859267 0.391267605,9.09795666 L3.10133805,15.0151496 L0.456182325,19.8931641 C0.227380395,20.2866532 0.438574642,20.799237 0.894268056,20.799237 L2.60674149,20.799237 C2.73856612,20.799237 2.86452988,20.7145258 2.91828593,20.5877951 L7.20319839,10.7457011 L8.23389587,13.0746698 C8.30786976,13.2348336 8.46231377,13.3413382 8.63326957,13.3413382 L12.3747878,13.3413382 C13.0614765,13.3413382 13.5099159,12.696613 13.2286008,12.1172491 L10.518518,6.2000559 L13.1636739,1.3224414 C13.3924558,0.928952467 13.1813555,0.416369066 12.7257822,0.416369066 L11.0226481,0.416369066 C10.8908227,0.416369066 10.7647246,0.501079975 10.7109686,0.627836965 L6.41856766,10.4695045 L5.38787018,8.14053565 C5.31389629,7.98037185 5.15945228,7.87386722 4.98849648,7.87386722 L1.24697827,7.87386722 C0.559388906,7.87386722 0.110949541,8.51859267 0.391267605,9.09795666 L3.10133805,15.0151496 L0.456182325,19.8931641 C0.227380395,20.2866532 0.438574642,20.799237 0.894268056,20.799237 L2.60674149,20.799237 C2.73856612,20.799237 2.86452988,20.7145258 2.91828593,20.5877951 L7.20319839,10.7457011 L8.23389587,13.0746698 C8.30786976,13.2348336 8.46231377,13.3413382 8.63326957,13.3413382 L12.3747878,13.3413382 C13.0614765,13.3413382 13.5099159,12.696613 13.2286008,12.1172491 L10.518518,6.2000559 Z"/>
                        </svg>
                        <span class="text-sm font-medium text-white">Clear Rules, Fair Terms</span>
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight leading-tight">
                        Terms of <span class="text-purple-200">Service</span>
                    </h1>
                    <p class="text-lg text-purple-100 mb-8 leading-relaxed max-w-lg">
                        Our terms are designed to be fair and transparent. We believe in clear communication with our community members.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#content" class="inline-flex items-center justify-center px-6 py-3 bg-white text-purple-600 font-semibold rounded-lg hover:bg-purple-50 transition-colors duration-200">
                            Read Full Terms
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition-colors duration-200">
                            Back Home
                        </a>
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
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-violet-100 dark:bg-violet-900/30 text-violet-700 dark:text-violet-400">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13.6915026,1.00091212 C13.4744554,0.646015105 13.1346885,0.415942515 12.7626282,0.415942515 L11.0151496,0.415942515 C10.8833242,0.415942515 10.7572261,0.500653425 10.7034701,0.627410414 L6.41856766,10.4695045 L5.38787018,8.14053565 C5.31389629,7.98037185 5.15945228,7.87386722 4.98849648,7.87386722 L1.24697827,7.87386722 C0.559388906,7.87386722 0.110949541,8.51859267 0.391267605,9.09795666 L3.10133805,15.0151496 L0.456182325,19.8931641 C0.227380395,20.2866532 0.438574642,20.799237 0.894268056,20.799237 L2.60674149,20.799237 C2.73856612,20.799237 2.86452988,20.7145258 2.91828593,20.5877951 L7.20319839,10.7457011 L8.23389587,13.0746698 C8.30786976,13.2348336 8.46231377,13.3413382 8.63326957,13.3413382 L12.3747878,13.3413382 C13.0614765,13.3413382 13.5099159,12.696613 13.2286008,12.1172491 L10.518518,6.2000559 L13.1636739,1.3224414 C13.3924558,0.928952467 13.1813555,0.416369066 12.7257822,0.416369066 L11.0226481,0.416369066 C10.8908227,0.416369066 10.7647246,0.501079975 10.7109686,0.627836965 L6.41856766,10.4695045 L5.38787018,8.14053565 C5.31389629,7.98037185 5.15945228,7.87386722 4.98849648,7.87386722 L1.24697827,7.87386722 C0.559388906,7.87386722 0.110949541,8.51859267 0.391267605,9.09795666 L3.10133805,15.0151496 L0.456182325,19.8931641 C0.227380395,20.2866532 0.438574642,20.799237 0.894268056,20.799237 L2.60674149,20.799237 C2.73856612,20.799237 2.86452988,20.7145258 2.91828593,20.5877951 L7.20319839,10.7457011 L8.23389587,13.0746698 C8.30786976,13.2348336 8.46231377,13.3413382 8.63326957,13.3413382 L12.3747878,13.3413382 C13.0614765,13.3413382 13.5099159,12.696613 13.2286008,12.1172491 L10.518518,6.2000559 Z"/>
                        </svg>
                        Terms & Conditions
                    </span>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-3 tracking-tight">
                    Terms of Service
                </h1>
                <p class="text-gray-600 dark:text-gray-400">
                    Last updated: {{ now()->format('F j, Y') }}
                </p>
            </div>

            <!-- Content -->
            <div class="space-y-8">
                <!-- Section 1 -->
                <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-violet-500/50 dark:hover:border-violet-500/50 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 flex items-center justify-center bg-violet-100 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400 rounded-lg">1</span>
                        Acceptance of Terms
                    </h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        By accessing and using the BugBusterBlog website (the "Service"), you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.
                    </p>
                </section>

                <!-- Section 2 -->
                <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-violet-500/50 dark:hover:border-violet-500/50 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg">2</span>
                        Use License
                    </h2>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                            Permission is granted to temporarily download one copy of the materials (information or software) on BugBusterBlog for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title, and under this license you may not:
                        </p>
                        <ul class="space-y-2 ml-4">
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-indigo-500 font-bold mt-0.5">a)</span>
                                <span>Modifying or copying the materials</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-indigo-500 font-bold mt-0.5">b)</span>
                                <span>Using the materials for any commercial purpose or for any public display</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-indigo-500 font-bold mt-0.5">c)</span>
                                <span>Attempting to decompile or reverse engineer any software contained on BugBusterBlog</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-indigo-500 font-bold mt-0.5">d)</span>
                                <span>Removing any copyright or other proprietary notations from the materials</span>
                            </li>
                            <li class="text-gray-700 dark:text-gray-300 flex items-start gap-3">
                                <span class="text-indigo-500 font-bold mt-0.5">e)</span>
                                <span>Transmitting the materials to another person or "mirroring" the materials</span>
                            </li>
                        </ul>
                    </div>
                </section>

                <!-- Section 3 -->
                <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-violet-500/50 dark:hover:border-violet-500/50 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 flex items-center justify-center bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 rounded-lg">3</span>
                        Disclaimer
                    </h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        The materials on BugBusterBlog are provided on an 'as is' basis. BugBusterBlog makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including, without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.
                    </p>
                </section>

                <!-- Section 4 -->
                <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-violet-500/50 dark:hover:border-violet-500/50 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 flex items-center justify-center bg-pink-100 dark:bg-pink-900/30 text-pink-600 dark:text-pink-400 rounded-lg">4</span>
                        Limitations
                    </h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        In no event shall BugBusterBlog or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on BugBusterBlog, even if BugBusterBlog or an authorized representative has been notified orally or in writing of the possibility of such damage.
                    </p>
                </section>

                <!-- Section 5 -->
                <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-violet-500/50 dark:hover:border-violet-500/50 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 flex items-center justify-center bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg">5</span>
                        User Content
                    </h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed mb-4">
                        Users may post or share content on BugBusterBlog. By posting or sharing content, you grant BugBusterBlog a worldwide, non-exclusive, royalty-free license to use, reproduce, modify, and distribute such content.
                    </p>
                    <div class="bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg p-4">
                        <p class="text-sm text-indigo-800 dark:text-indigo-300">
                            You agree not to post content that is unlawful, defamatory, obscene, or otherwise objectionable, or that infringes on intellectual property rights.
                        </p>
                    </div>
                </section>

                <!-- Section 6 -->
                <section class="bg-white dark:bg-gray-800/50 rounded-xl p-6 lg:p-8 border border-gray-200 dark:border-gray-700 hover:border-violet-500/50 dark:hover:border-violet-500/50 transition-colors duration-300">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 flex items-center justify-center bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-lg">6</span>
                        Modifications
                    </h2>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">
                        BugBusterBlog may revise these terms of service for the Website at any time without notice. By using this Website, you are agreeing to be bound by the then current version of these terms of service.
                    </p>
                </section>

                <!-- Section 7 -->
                <section class="bg-gradient-to-br from-violet-50 dark:from-violet-900/20 to-indigo-50 dark:to-indigo-900/20 rounded-xl p-6 lg:p-8 border border-violet-200 dark:border-violet-800">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 flex items-center justify-center bg-violet-100 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400 rounded-lg">7</span>
                        Contact Information
                    </h2>
                    <p class="text-gray-700 dark:text-gray-300 mb-4">
                        If you have any questions about these Terms of Service, please contact us:
                    </p>
                    <div class="flex flex-col gap-3">
                        <a href="mailto:hello@blogsite.com" class="inline-flex items-center gap-2 text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 transition font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            hello@blogsite.com
                        </a>
                    </div>
                </section>
            </div>

            <!-- CTA Back -->
            <div class="mt-12 flex justify-center gap-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-violet-600 hover:bg-violet-700 dark:bg-violet-600 dark:hover:bg-violet-500 text-white font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
