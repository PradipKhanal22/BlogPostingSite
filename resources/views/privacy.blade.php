<x-app-layout>
    <div class="bg-white dark:bg-gray-950">

        <!-- Hero Section - Enhanced with better gradient and glassmorphism -->
        <div class="relative bg-gradient-to-br from-indigo-900 via-purple-900 to-violet-900 overflow-hidden">
            <!-- Animated background elements -->
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff15_1px,transparent_1px)] [background-size:50px_50px]"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse delay-1000"></div>

            <div class="max-w-7xl mx-auto px-6 py-24 lg:py-32 relative z-10">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-white text-sm font-medium mb-6 shadow-lg">
                        <span class="text-yellow-300">🔒</span> Privacy &amp; Trust
                        <span class="w-1 h-1 bg-white/40 rounded-full"></span>
                        <span class="opacity-90">Effective: {{ now()->format('F j, Y') }}</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-white tracking-tight leading-none mb-6">
                        Your Privacy,
                        <span class="bg-gradient-to-r from-indigo-200 to-purple-200 bg-clip-text text-transparent">Our Promise</span>
                    </h1>

                    <p class="text-xl text-indigo-100 leading-relaxed max-w-xl">
                        We believe transparency builds trust. This Privacy Policy explains how we collect, use, and protect your information.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-6 text-sm text-indigo-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Last updated: <span class="font-medium text-white">{{ now()->format('F j, Y') }}</span>
                        </div>
                        <div class="hidden sm:block h-px w-8 bg-white/30"></div>
                        <a href="#toc" class="hover:text-white transition-colors flex items-center gap-1 group">
                            Jump to sections
                            <svg class="w-4 h-4 group-hover:translate-y-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m14-8l-7 7-7-7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-16">

            <!-- Table of Contents - Enhanced with sticky notes style -->
            <div id="toc" class="bg-gray-50 dark:bg-gray-900/50 backdrop-blur-sm border border-gray-200 dark:border-gray-800 rounded-2xl p-8 mb-16 shadow-sm sticky top-24 z-20">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        On this page
                    </h3>
                    <div class="text-xs text-gray-500 dark:text-gray-400 hidden sm:block">Click to navigate</div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-3 text-sm mt-5">
                    <a href="#introduction" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        Introduction
                    </a>
                    <a href="#information" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        Information We Collect
                    </a>
                    <a href="#cookies" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        Cookies &amp; Tracking
                    </a>
                    <a href="#use" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        How We Use Your Data
                    </a>
                    <a href="#sharing" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        Data Sharing
                    </a>
                    <a href="#international" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        International Transfers
                    </a>
                    <a href="#security" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        Data Security
                    </a>
                    <a href="#rights" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        Your Privacy Rights
                    </a>
                    <a href="#contact" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-300">
                        <span class="text-indigo-400 group-hover:translate-x-0.5 transition">→</span>
                        Contact Us
                    </a>
                </div>
            </div>

            <div class="space-y-16">

                <!-- Section 1: Introduction - Enhanced with legal context -->
                <section id="introduction" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-xl font-bold text-indigo-600 dark:text-indigo-400 shadow-sm">01</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Introduction</h2>
                    </div>
                    <div class="prose dark:prose-invert max-w-none text-gray-600 dark:text-gray-300 leading-relaxed space-y-4">
                        <p><strong class="text-gray-900 dark:text-white">BugBusterBlog</strong> ("we", "us", "our") operates the website <a href="#" class="text-indigo-600 hover:text-indigo-700 underline">bugbusterblog.com</a> (the "Service"). We are committed to protecting your privacy and ensuring you have a safe and secure experience on our platform.</p>
                        <p>This Privacy Policy explains our practices regarding the collection, use, disclosure, and safeguarding of your information when you visit our website, use our services, or interact with our content. It applies to all users, including visitors, registered users, and contributors.</p>
                        <p class="bg-gray-50 dark:bg-gray-800/50 p-4 rounded-xl border-l-4 border-indigo-500 text-sm">By accessing or using our Service, you acknowledge that you have read and understood this Privacy Policy. If you disagree with any part of this policy, please do not use our Service.</p>
                    </div>
                </section>

                <!-- Section 2: Information We Collect - More detailed and structured -->
                <section id="information" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-violet-100 dark:bg-violet-900/50 flex items-center justify-center text-xl font-bold text-violet-600 dark:text-violet-400 shadow-sm">02</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Information We Collect</h2>
                    </div>
                    <div class="space-y-6">
                        <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden shadow-sm">
                            <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4 bg-gray-50 dark:bg-gray-800/60">
                                <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    Personal Information
                                </h3>
                            </div>
                            <div class="px-6 py-5">
                                <ul class="space-y-3">
                                    <li class="flex gap-3 text-gray-700 dark:text-gray-300"><span class="text-emerald-500 mt-1">•</span> <span><strong class="font-medium">Account Information</strong> — Name, email address, username, and password (encrypted)</span></li>
                                    <li class="flex gap-3 text-gray-700 dark:text-gray-300"><span class="text-emerald-500 mt-1">•</span> <span><strong class="font-medium">Profile Data</strong> — Profile picture, bio, social media links, and preferences</span></li>
                                    <li class="flex gap-3 text-gray-700 dark:text-gray-300"><span class="text-emerald-500 mt-1">•</span> <span><strong class="font-medium">Communications</strong> — Messages, comments, feedback, and support inquiries</span></li>
                                    <li class="flex gap-3 text-gray-700 dark:text-gray-300"><span class="text-emerald-500 mt-1">•</span> <span><strong class="font-medium">Payment Information</strong> — If applicable, processed securely via third-party processors (we do not store full payment details)</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden shadow-sm">
                            <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4 bg-gray-50 dark:bg-gray-800/60">
                                <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                    </svg>
                                    Technical &amp; Usage Data
                                </h3>
                            </div>
                            <div class="px-6 py-5">
                                <ul class="space-y-3">
                                    <li class="flex gap-3 text-gray-700 dark:text-gray-300"><span class="text-emerald-500 mt-1">•</span> <span><strong class="font-medium">Device Information</strong> — IP address, browser type, operating system, device identifiers</span></li>
                                    <li class="flex gap-3 text-gray-700 dark:text-gray-300"><span class="text-emerald-500 mt-1">•</span> <span><strong class="font-medium">Activity Data</strong> — Pages visited, time spent, clicks, scroll depth, and referring URLs</span></li>
                                    <li class="flex gap-3 text-gray-700 dark:text-gray-300"><span class="text-emerald-500 mt-1">•</span> <span><strong class="font-medium">Performance Data</strong> — Load times, error reports, and crash logs</span></li>
                                </ul>
                            </div>
                        </div>

                        <div class="bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 rounded-2xl p-5">
                            <p class="text-sm text-amber-800 dark:text-amber-300 flex gap-3">
                                <span class="text-xl">ℹ️</span>
                                <span>We do <strong>not</strong> collect sensitive personal data (e.g., racial or ethnic origin, political opinions, religious beliefs, health information, or biometric data) unless you voluntarily provide it with explicit consent.</span>
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Section: Cookies & Tracking - New section -->
                <section id="cookies" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-cyan-100 dark:bg-cyan-900/50 flex items-center justify-center text-xl font-bold text-cyan-600 dark:text-cyan-400 shadow-sm">🍪</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Cookies &amp; Tracking Technologies</h2>
                    </div>
                    <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">We use cookies and similar tracking technologies to enhance your browsing experience, analyze website traffic, and personalize content. Cookies are small text files stored on your device.</p>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4">
                                <span class="font-medium text-gray-900 dark:text-white block mb-1">Essential Cookies</span>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Required for core functionality (login, security, form submissions). Cannot be disabled.</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4">
                                <span class="font-medium text-gray-900 dark:text-white block mb-1">Analytics Cookies</span>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Help us understand how visitors interact with our site (e.g., Google Analytics).</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4">
                                <span class="font-medium text-gray-900 dark:text-white block mb-1">Preference Cookies</span>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Remember your settings and language preferences.</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4">
                                <span class="font-medium text-gray-900 dark:text-white block mb-1">Marketing Cookies</span>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Used to deliver relevant advertisements (optional, with consent).</p>
                            </div>
                        </div>
                        <div class="pt-2">
                            <a href="#" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium inline-flex items-center gap-1">
                                Manage cookie preferences
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>
                </section>

                <!-- Section 3: How We Use Your Data - Enhanced with legal basis -->
                <section id="use" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center text-xl font-bold text-purple-600 dark:text-purple-400 shadow-sm">03</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">How We Use Your Data</h2>
                    </div>
                    <div class="grid md:grid-cols-2 gap-5">
                        <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 hover:border-purple-200 dark:hover:border-purple-800 transition-all shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center mb-3">🎯</div>
                            <h4 class="font-semibold mb-2 text-gray-900 dark:text-white">Provide &amp; Improve Services</h4>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Create and manage your account, publish your articles, enable community features, and personalize your feed.</p>
                            <span class="text-xs text-gray-400 mt-3 block">Legal basis: Contract performance</span>
                        </div>
                        <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 hover:border-purple-200 dark:hover:border-purple-800 transition-all shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center mb-3">📊</div>
                            <h4 class="font-semibold mb-2 text-gray-900 dark:text-white">Analytics &amp; Optimization</h4>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Analyze usage patterns, A/B test features, and improve content relevance and platform performance.</p>
                            <span class="text-xs text-gray-400 mt-3 block">Legal basis: Legitimate interest</span>
                        </div>
                        <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 hover:border-purple-200 dark:hover:border-purple-800 transition-all shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center mb-3">📧</div>
                            <h4 class="font-semibold mb-2 text-gray-900 dark:text-white">Communication</h4>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Send account updates, security alerts, newsletters, and respond to your inquiries or support requests.</p>
                            <span class="text-xs text-gray-400 mt-3 block">Legal basis: Consent / Legitimate interest</span>
                        </div>
                        <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-5 hover:border-purple-200 dark:hover:border-purple-800 transition-all shadow-sm">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center mb-3">🛡️</div>
                            <h4 class="font-semibold mb-2 text-gray-900 dark:text-white">Security &amp; Compliance</h4>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Detect and prevent fraud, enforce our terms of service, and comply with legal obligations.</p>
                            <span class="text-xs text-gray-400 mt-3 block">Legal basis: Legal obligation</span>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Data Sharing - New with more clarity -->
                <section id="sharing" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 dark:bg-orange-900/50 flex items-center justify-center text-xl font-bold text-orange-600 dark:text-orange-400 shadow-sm">04</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Data Sharing &amp; Disclosure</h2>
                    </div>
                    <div class="space-y-5">
                        <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-6">
                            <p class="text-gray-700 dark:text-gray-300 mb-4">We do <strong>not</strong> sell your personal information. We may share your data in the following circumstances:</p>
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div class="flex gap-3 items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                    <div><span class="font-medium">Service Providers</span><p class="text-sm text-gray-500 dark:text-gray-400">Hosting, analytics, email delivery, payment processing</p></div>
                                </div>
                                <div class="flex gap-3 items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <div><span class="font-medium">Legal Requirements</span><p class="text-sm text-gray-500 dark:text-gray-400">Court orders, subpoenas, or regulatory requests</p></div>
                                </div>
                                <div class="flex gap-3 items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    <div><span class="font-medium">Business Transfers</span><p class="text-sm text-gray-500 dark:text-gray-400">Merger, acquisition, or asset sale (with notice)</p></div>
                                </div>
                                <div class="flex gap-3 items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <div><span class="font-medium">With Your Consent</span><p class="text-sm text-gray-500 dark:text-gray-400">When you explicitly authorize sharing</p></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section: International Data Transfers - New -->
                <section id="international" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-teal-100 dark:bg-teal-900/50 flex items-center justify-center text-xl font-bold text-teal-600 dark:text-teal-400 shadow-sm">🌍</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">International Data Transfers</h2>
                    </div>
                    <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm">
                        <p class="text-gray-700 dark:text-gray-300">Your information may be transferred to and processed in countries other than your country of residence. These countries may have data protection laws different from your jurisdiction. We ensure appropriate safeguards are in place, such as:</p>
                        <ul class="mt-4 space-y-2">
                            <li class="flex gap-3 text-gray-600 dark:text-gray-400 text-sm"><span>✓</span> Standard Contractual Clauses approved by the European Commission</li>
                            <li class="flex gap-3 text-gray-600 dark:text-gray-400 text-sm"><span>✓</span> Binding Corporate Rules where applicable</li>
                            <li class="flex gap-3 text-gray-600 dark:text-gray-400 text-sm"><span>✓</span> Transfers only to countries with adequacy decisions from relevant authorities</li>
                        </ul>
                    </div>
                </section>

                <!-- Section 5: Security - Enhanced with details -->
                <section id="security" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center text-xl font-bold text-emerald-600 dark:text-emerald-400 shadow-sm">05</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Data Security</h2>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-950/40 dark:to-teal-950/40 border border-emerald-100 dark:border-emerald-900 rounded-2xl p-8 shadow-sm">
                        <div class="flex flex-wrap gap-6 justify-between items-start">
                            <div class="space-y-2">
                                <p class="text-gray-800 dark:text-gray-200 font-medium">We implement industry-standard security measures including:</p>
                                <ul class="space-y-2 text-gray-700 dark:text-gray-300 text-sm">
                                    <li class="flex gap-2">🔒 <span>End-to-end encryption for sensitive data</span></li>
                                    <li class="flex gap-2">🛡️ <span>Regular security audits and penetration testing</span></li>
                                    <li class="flex gap-2">👨‍💻 <span>Access controls and multi-factor authentication for staff</span></li>
                                    <li class="flex gap-2">📦 <span>Secure data backup and disaster recovery procedures</span></li>
                                </ul>
                            </div>
                            <div class="bg-white/50 dark:bg-gray-800/50 rounded-xl p-4 max-w-xs">
                                <p class="text-xs text-gray-500 dark:text-gray-400">⚠️ While we strive to protect your data, no method of transmission over the Internet is 100% secure. You use our Service at your own risk.</p>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-emerald-200 dark:border-emerald-800">
                            <p class="text-sm text-gray-600 dark:text-gray-400"><strong class="font-medium">Data Retention:</strong> We retain your personal information only as long as necessary for the purposes outlined in this policy, or as required by law. Account data is kept while your account is active, plus a reasonable period afterward for backup and legal compliance.</p>
                        </div>
                    </div>
                </section>

                <!-- Section 6: Your Rights - Comprehensive legal rights -->
                <section id="rights" class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center text-xl font-bold text-amber-600 dark:text-amber-400 shadow-sm">06</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Your Privacy Rights</h2>
                    </div>
                    <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl overflow-hidden shadow-sm">
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            <div class="p-5 flex flex-wrap gap-4 justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-800/30 transition">
                                <div><span class="font-medium text-gray-900 dark:text-white">Access &amp; Portability</span><p class="text-sm text-gray-500 dark:text-gray-400">Request a copy of your personal data in a structured format</p></div>
                                <a href="#" class="text-indigo-600 text-sm font-medium">Request →</a>
                            </div>
                            <div class="p-5 flex flex-wrap gap-4 justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-800/30 transition">
                                <div><span class="font-medium text-gray-900 dark:text-white">Rectification</span><p class="text-sm text-gray-500 dark:text-gray-400">Correct inaccurate or incomplete information</p></div>
                                <a href="#" class="text-indigo-600 text-sm font-medium">Request →</a>
                            </div>
                            <div class="p-5 flex flex-wrap gap-4 justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-800/30 transition">
                                <div><span class="font-medium text-gray-900 dark:text-white">Erasure (Right to be Forgotten)</span><p class="text-sm text-gray-500 dark:text-gray-400">Request deletion of your personal data, subject to legal exceptions</p></div>
                                <a href="#" class="text-indigo-600 text-sm font-medium">Request →</a>
                            </div>
                            <div class="p-5 flex flex-wrap gap-4 justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-800/30 transition">
                                <div><span class="font-medium text-gray-900 dark:text-white">Restriction &amp; Objection</span><p class="text-sm text-gray-500 dark:text-gray-400">Limit processing or object to certain uses of your data</p></div>
                                <a href="#" class="text-indigo-600 text-sm font-medium">Request →</a>
                            </div>
                            <div class="p-5 flex flex-wrap gap-4 justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-800/30 transition">
                                <div><span class="font-medium text-gray-900 dark:text-white">Withdraw Consent</span><p class="text-sm text-gray-500 dark:text-gray-400">Opt-out of marketing communications at any time</p></div>
                                <a href="#" class="text-indigo-600 text-sm font-medium">Unsubscribe →</a>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 text-sm text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-800/30 rounded-xl p-4">
                        <p><strong>For EU/EEA residents:</strong> You also have the right to lodge a complaint with your local supervisory authority. <strong>For California residents:</strong> We do not sell your personal information as defined by the CCPA/CPRA.</p>
                    </div>
                </section>

                <!-- Children's Privacy - New responsible section -->
                <section class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-rose-100 dark:bg-rose-900/50 flex items-center justify-center text-xl font-bold text-rose-600 dark:text-rose-400 shadow-sm">👶</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Children's Privacy</h2>
                    </div>
                    <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-6">
                        <p class="text-gray-700 dark:text-gray-300">Our Service is not directed to individuals under the age of 13 (or 16 in certain jurisdictions). We do not knowingly collect personal information from children. If you believe a child has provided us with personal data, please contact us immediately, and we will take steps to delete such information.</p>
                    </div>
                </section>

                <!-- Policy Updates -->
                <section class="scroll-mt-28">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-xl font-bold text-slate-600 dark:text-slate-400 shadow-sm">📅</div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Changes to This Privacy Policy</h2>
                    </div>
                    <div class="bg-white dark:bg-gray-800/40 border border-gray-200 dark:border-gray-700 rounded-2xl p-6">
                        <p class="text-gray-700 dark:text-gray-300">We may update this Privacy Policy from time to time. We will notify you of any material changes by posting the new policy on this page and updating the "Last updated" date. You are advised to review this page periodically for changes.</p>
                        <div class="mt-4 flex items-center gap-2 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <span>Significant changes will be communicated via email or site notification.</span>
                        </div>
                    </div>
                </section>

                <!-- Contact Section - Enhanced -->
                <section id="contact" class="scroll-mt-28">
                    <div class="bg-gradient-to-br from-indigo-50 to-violet-50 dark:from-indigo-950/40 dark:to-violet-950/40 rounded-2xl p-8 shadow-sm border border-indigo-100 dark:border-indigo-900">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-full bg-indigo-200 dark:bg-indigo-800 flex items-center justify-center text-xl">✉️</div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Contact Us</h2>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 mb-5">
                            If you have any questions, concerns, or requests regarding this Privacy Policy or our data practices, please contact our Data Protection Officer:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-4 mb-6">
                            <div class="bg-white/60 dark:bg-gray-800/40 rounded-xl p-4">
                                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Email</p>
                                <a href="mailto:privacy@bugbusterblog.com" class="text-indigo-600 hover:text-indigo-700 font-medium">privacy@bugbusterblog.com</a>
                            </div>
                            <div class="bg-white/60 dark:bg-gray-800/40 rounded-xl p-4">
                                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Mail</p>
                                <p class="text-gray-700 dark:text-gray-300 text-sm">BugBusterBlog, Attn: Privacy Office, 123 Tech Street, San Francisco, CA 94107</p>
                            </div>
                        </div>
                        <div class="flex gap-4 pt-2 border-t border-indigo-200 dark:border-indigo-800/50">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl transition-all font-medium shadow-sm">
                                ← Back to Home
                            </a>
                            <a href="#" class="inline-flex items-center gap-2 text-sm border border-gray-300 dark:border-gray-600 hover:border-indigo-500 px-5 py-2.5 rounded-xl transition-all font-medium text-gray-700 dark:text-gray-300">
                                Download Policy (PDF)
                            </a>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Footer note -->
            <div class="mt-16 text-center text-xs text-gray-400 border-t border-gray-200 dark:border-gray-800 pt-8">
                <p>This Privacy Policy is compliant with GDPR, CCPA/CPRA, and other applicable privacy frameworks.</p>
                <p class="mt-1">BugBusterBlog — Where bugs meet solutions, and privacy meets respect.</p>
            </div>
        </div>
    </div>

    <style>
        .scroll-mt-28 {
            scroll-margin-top: 110px;
        }
        html {
            scroll-behavior: smooth;
        }
        /* Better focus visibility */
        :focus-visible {
            outline: 2px solid #6366f1;
            outline-offset: 2px;
            border-radius: 4px;
        }
    </style>
</x-app-layout>
