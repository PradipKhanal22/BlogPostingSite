<x-app-layout>
    <!-- Hero Section - Enhanced Terms of Service -->
    <div class="relative w-full bg-gradient-to-br from-violet-600 via-purple-500 to-indigo-600 dark:from-violet-800 dark:via-purple-700 dark:to-indigo-800 overflow-hidden">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-32 -right-32 w-64 h-64 bg-white/5 rounded-full blur-3xl animate-pulse" style="animation-delay: 1000ms;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(#ffffff15_1px,transparent_1px)] [background-size:50px_50px] opacity-30"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-20 lg:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Right Visual - Gavel/Scale icon representing terms -->
                <div class="hidden lg:flex justify-center items-center order-last lg:order-first">
                    <div class="relative w-72 h-72">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-white/5 rounded-3xl rotate-12 blur-2xl animate-pulse"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="relative">
                                <svg class="w-48 h-48 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <div class="absolute -top-6 -right-6 w-16 h-16 bg-white/20 rounded-full blur-xl"></div>
                                <div class="absolute -bottom-6 -left-6 w-20 h-20 bg-purple-300/20 rounded-full blur-xl"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Left Content -->
                <div>
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/30 mb-6">
                        <svg class="w-5 h-5 text-white mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span class="text-sm font-medium text-white">Legally Binding Agreement</span>
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-bold text-white mb-6 tracking-tight leading-tight">
                        Terms of <span class="bg-gradient-to-r from-purple-200 to-indigo-200 bg-clip-text text-transparent">Service</span>
                    </h1>
                    <p class="text-xl text-purple-100 mb-8 leading-relaxed max-w-lg">
                        Our terms establish a clear, fair, and transparent relationship with our community. Please read them carefully before using our platform.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#full-terms" class="inline-flex items-center justify-center px-6 py-3 bg-white text-purple-600 font-semibold rounded-xl hover:bg-purple-50 transition-all duration-200 shadow-lg hover:shadow-xl">
                            Read Full Terms
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 border border-white/30 text-white font-semibold rounded-xl hover:bg-white/10 transition-all duration-200 backdrop-blur-sm">
                            Back to Home
                        </a>
                    </div>
                    <div class="mt-8 flex items-center gap-6 text-sm text-purple-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Effective: {{ now()->format('F j, Y') }}
                        </div>
                        <div class="h-px w-6 bg-white/30"></div>
                        <a href="#toc" class="hover:text-white transition-colors flex items-center gap-1 group">
                            Jump to sections
                            <svg class="w-4 h-4 group-hover:translate-y-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13l-7 7-7-7m14-8l-7 7-7-7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="relative bg-gray-50 dark:bg-gray-950 py-16 lg:py-24">
        <!-- Subtle background pattern -->
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(#1f2937_0.8px,transparent_1px)] [background-size:40px_40px] opacity-0 dark:opacity-30"></div>

        <div class="max-w-4xl mx-auto px-6 lg:px-8">

            <!-- Table of Contents -->
            <div id="toc" class="bg-white dark:bg-gray-900/80 backdrop-blur-sm border border-gray-200 dark:border-gray-800 rounded-2xl p-8 mb-12 shadow-sm sticky top-24 z-20">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        On this page
                    </h3>
                    <div class="text-xs text-gray-500 dark:text-gray-400 hidden sm:block">Click to navigate</div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-3 text-sm mt-5">
                    <a href="#acceptance" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Acceptance
                    </a>
                    <a href="#license" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Use License
                    </a>
                    <a href="#user-accounts" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        User Accounts
                    </a>
                    <a href="#user-content" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        User Content
                    </a>
                    <a href="#prohibited" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Prohibited Conduct
                    </a>
                    <a href="#intellectual-property" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Intellectual Property
                    </a>
                    <a href="#disclaimers" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Disclaimers
                    </a>
                    <a href="#limitations" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Limitations
                    </a>
                    <a href="#modifications" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Modifications
                    </a>
                    <a href="#governing-law" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Governing Law
                    </a>
                    <a href="#termination" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Termination
                    </a>
                    <a href="#contact" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors flex items-center gap-2 group text-gray-600 dark:text-gray-400">
                        <span class="text-violet-400 group-hover:translate-x-0.5 transition">→</span>
                        Contact Us
                    </a>
                </div>
            </div>

            <!-- Terms Content -->
            <div id="full-terms" class="space-y-6">
                <!-- Section 1: Acceptance -->
                <section id="acceptance" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-violet-300 dark:hover:border-violet-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-violet-100 dark:bg-violet-900/40 text-violet-600 dark:text-violet-400 rounded-xl text-xl font-bold shadow-sm">1</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Acceptance of Terms</h2>
                    </div>
                    <div class="space-y-3 text-gray-700 dark:text-gray-300 leading-relaxed">
                        <p>By accessing and using BugBusterBlog ("we", "us", "our", or the "Service"), you agree to be bound by these Terms of Service ("Terms"). If you do not agree to all of these Terms, you may not access or use the Service.</p>
                        <p>These Terms apply to all visitors, users, and others who access or use the Service, including but not limited to registered users, content contributors, and commenters.</p>
                        <div class="bg-amber-50 dark:bg-amber-950/30 border-l-4 border-amber-500 p-4 rounded-r-xl mt-4">
                            <p class="text-sm text-amber-800 dark:text-amber-300">⚠️ <strong class="font-medium">Important:</strong> These Terms constitute a legally binding agreement. By using our Service, you acknowledge that you have read, understood, and agree to be bound by them.</p>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Use License -->
                <section id="license" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-indigo-300 dark:hover:border-indigo-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 rounded-xl text-xl font-bold shadow-sm">2</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Use License</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">Subject to your compliance with these Terms, we grant you a limited, non-exclusive, non-transferable, revocable license to access and use the Service for your personal, non-commercial use.</p>
                        <p class="text-gray-700 dark:text-gray-300 font-medium">You may not, under this license:</p>
                        <ul class="space-y-3 ml-4">
                            <li class="flex items-start gap-3"><span class="text-indigo-500 font-bold mt-0.5">•</span><span class="text-gray-700 dark:text-gray-300">Modify, copy, or create derivative works of any materials from the Service</span></li>
                            <li class="flex items-start gap-3"><span class="text-indigo-500 font-bold mt-0.5">•</span><span class="text-gray-700 dark:text-gray-300">Use the materials for any commercial purpose without explicit written permission</span></li>
                            <li class="flex items-start gap-3"><span class="text-indigo-500 font-bold mt-0.5">•</span><span class="text-gray-700 dark:text-gray-300">Attempt to decompile, reverse engineer, or disassemble any software or underlying code</span></li>
                            <li class="flex items-start gap-3"><span class="text-indigo-500 font-bold mt-0.5">•</span><span class="text-gray-700 dark:text-gray-300">Remove, obscure, or alter any proprietary notices or labels</span></li>
                            <li class="flex items-start gap-3"><span class="text-indigo-500 font-bold mt-0.5">•</span><span class="text-gray-700 dark:text-gray-300">Transfer, sublicense, or assign your rights to access the Service</span></li>
                        </ul>
                    </div>
                </section>

                <!-- Section 3: User Accounts (New) -->
                <section id="user-accounts" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-purple-300 dark:hover:border-purple-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-xl text-xl font-bold shadow-sm">3</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">User Accounts</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">To access certain features of the Service, you may be required to create an account. You agree to:</p>
                        <ul class="space-y-2 ml-4">
                            <li class="flex items-start gap-3"><span class="text-purple-500">✓</span><span class="text-gray-700 dark:text-gray-300">Provide accurate, current, and complete information during registration</span></li>
                            <li class="flex items-start gap-3"><span class="text-purple-500">✓</span><span class="text-gray-700 dark:text-gray-300">Maintain the security and confidentiality of your password and account</span></li>
                            <li class="flex items-start gap-3"><span class="text-purple-500">✓</span><span class="text-gray-700 dark:text-gray-300">Promptly notify us of any unauthorized access or breach of security</span></li>
                            <li class="flex items-start gap-3"><span class="text-purple-500">✓</span><span class="text-gray-700 dark:text-gray-300">Accept responsibility for all activities that occur under your account</span></li>
                        </ul>
                        <p class="text-gray-700 dark:text-gray-300">You must be at least 13 years old to create an account (or 16 in certain jurisdictions). We reserve the right to suspend or terminate accounts that violate these Terms.</p>
                    </div>
                </section>

                <!-- Section 4: User Content -->
                <section id="user-content" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-pink-300 dark:hover:border-pink-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-pink-100 dark:bg-pink-900/40 text-pink-600 dark:text-pink-400 rounded-xl text-xl font-bold shadow-sm">4</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">User Content</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">Our Service allows you to post, comment, share, or otherwise submit content ("User Content"). You retain all ownership rights to the content you submit. However, by submitting User Content, you grant BugBusterBlog a worldwide, non-exclusive, royalty-free, perpetual, and transferable license to use, reproduce, modify, adapt, publish, and distribute such content in connection with the Service.</p>
                        <div class="bg-pink-50 dark:bg-pink-950/30 border border-pink-200 dark:border-pink-800 rounded-xl p-5">
                            <p class="text-sm text-pink-800 dark:text-pink-300 font-medium mb-2">You represent and warrant that:</p>
                            <ul class="space-y-1 text-sm text-pink-700 dark:text-pink-400 ml-4">
                                <li>• Your User Content does not violate any third-party rights, including copyright, trademark, privacy, or publicity rights</li>
                                <li>• Your User Content is not unlawful, defamatory, obscene, harassing, or otherwise objectionable</li>
                                <li>• You have obtained all necessary consents and permissions to submit the content</li>
                            </ul>
                        </div>
                        <p class="text-gray-700 dark:text-gray-300 text-sm">We reserve the right, but not the obligation, to monitor, edit, or remove any User Content at our sole discretion.</p>
                    </div>
                </section>

                <!-- Section 5: Prohibited Conduct (New) -->
                <section id="prohibited" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-red-300 dark:hover:border-red-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-xl text-xl font-bold shadow-sm">5</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Prohibited Conduct</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">You agree not to engage in any of the following prohibited activities:</p>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                                <div class="font-medium text-gray-900 dark:text-white mb-1">⛔ Illegal Activities</div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Violating any applicable laws or regulations</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                                <div class="font-medium text-gray-900 dark:text-white mb-1">🕸️ Harmful Code</div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Uploading viruses, malware, or malicious scripts</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                                <div class="font-medium text-gray-900 dark:text-white mb-1">📧 Spam</div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Sending unsolicited promotions or spam</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                                <div class="font-medium text-gray-900 dark:text-white mb-1">🤖 Scraping</div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Using automated systems to scrape or collect data</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                                <div class="font-medium text-gray-900 dark:text-white mb-1">🎭 Impersonation</div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Impersonating another person or entity</p>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                                <div class="font-medium text-gray-900 dark:text-white mb-1">💥 Interference</div>
                                <p class="text-xs text-gray-600 dark:text-gray-400">Disrupting or interfering with the Service</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 6: Intellectual Property -->
                <section id="intellectual-property" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-xl text-xl font-bold shadow-sm">6</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Intellectual Property Rights</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">The Service and its original content (excluding User Content), features, and functionality are and will remain the exclusive property of BugBusterBlog and its licensors. The Service is protected by copyright, trademark, and other laws of both the United States and foreign countries.</p>
                        <p class="text-gray-700 dark:text-gray-300">Our trademarks and trade dress may not be used in connection with any product or service without the prior written consent of BugBusterBlog.</p>
                        <div class="bg-blue-50 dark:bg-blue-950/30 rounded-xl p-4">
                            <p class="text-sm text-blue-800 dark:text-blue-300">📌 <strong>Copyright Infringement:</strong> If you believe any material on our Service infringes your copyright, please contact us with a detailed notice. We respond promptly to valid infringement notices.</p>
                        </div>
                    </div>
                </section>

                <!-- Section 7: Disclaimers -->
                <section id="disclaimers" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-green-300 dark:hover:border-green-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-xl text-xl font-bold shadow-sm">7</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Disclaimer of Warranties</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">THE SERVICE IS PROVIDED ON AN "AS IS" AND "AS AVAILABLE" BASIS. TO THE FULLEST EXTENT PERMITTED BY LAW, BUG BUSTER BLOG DISCLAIMS ALL WARRANTIES OF ANY KIND, WHETHER EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO:</p>
                        <ul class="space-y-2 ml-4">
                            <li class="flex items-start gap-3"><span class="text-green-500">•</span><span class="text-gray-700 dark:text-gray-300">IMPLIED WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE, AND NON-INFRINGEMENT</span></li>
                            <li class="flex items-start gap-3"><span class="text-green-500">•</span><span class="text-gray-700 dark:text-gray-300">WARRANTIES THAT THE SERVICE WILL BE UNINTERRUPTED, SECURE, OR ERROR-FREE</span></li>
                            <li class="flex items-start gap-3"><span class="text-green-500">•</span><span class="text-gray-700 dark:text-gray-300">WARRANTIES REGARDING THE ACCURACY, RELIABILITY, OR CURRENCY OF ANY CONTENT</span></li>
                        </ul>
                        <p class="text-gray-700 dark:text-gray-300 text-sm">No advice or information obtained from us shall create any warranty not expressly stated in these Terms.</p>
                    </div>
                </section>

                <!-- Section 8: Limitations -->
                <section id="limitations" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-orange-300 dark:hover:border-orange-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-xl text-xl font-bold shadow-sm">8</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Limitation of Liability</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">TO THE MAXIMUM EXTENT PERMITTED BY APPLICABLE LAW, IN NO EVENT SHALL BUG BUSTER BLOG OR ITS DIRECTORS, EMPLOYEES, PARTNERS, AGENTS, SUPPLIERS, OR AFFILIATES BE LIABLE FOR ANY INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES, INCLUDING WITHOUT LIMITATION, LOSS OF PROFITS, DATA, USE, GOODWILL, OR OTHER INTANGIBLE LOSSES, RESULTING FROM:</p>
                        <ul class="space-y-2 ml-4">
                            <li class="flex items-start gap-3"><span class="text-orange-500">(i)</span><span class="text-gray-700 dark:text-gray-300">Your use or inability to use the Service</span></li>
                            <li class="flex items-start gap-3"><span class="text-orange-500">(ii)</span><span class="text-gray-700 dark:text-gray-300">Any conduct or content of any third party on the Service</span></li>
                            <li class="flex items-start gap-3"><span class="text-orange-500">(iii)</span><span class="text-gray-700 dark:text-gray-300">Unauthorized access, use, or alteration of your transmissions or content</span></li>
                        </ul>
                        <p class="text-gray-700 dark:text-gray-300 font-medium">Our total liability to you for all claims shall not exceed the amount you paid us, if any, in the past 12 months.</p>
                    </div>
                </section>

                <!-- Section 9: Governing Law (New) -->
                <section id="governing-law" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-cyan-300 dark:hover:border-cyan-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-cyan-100 dark:bg-cyan-900/40 text-cyan-600 dark:text-cyan-400 rounded-xl text-xl font-bold shadow-sm">9</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Governing Law &amp; Dispute Resolution</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">These Terms shall be governed and construed in accordance with the laws of the State of California, without regard to its conflict of law provisions.</p>
                        <p class="text-gray-700 dark:text-gray-300">Any dispute arising from or relating to these Terms or the Service shall be resolved through binding arbitration administered by the American Arbitration Association, rather than in court, except that you may assert claims in small claims court if your claims qualify. The arbitration shall take place in San Francisco County, California.</p>
                        <div class="flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>You agree to file any claim within one year after it arose, or it is permanently barred.</span>
                        </div>
                    </div>
                </section>

                <!-- Section 10: Termination (New) -->
                <section id="termination" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-rose-300 dark:hover:border-rose-700 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-xl text-xl font-bold shadow-sm">10</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Termination</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">We may terminate or suspend your account and bar access to the Service immediately, without prior notice or liability, under our sole discretion, for any reason whatsoever, including without limitation a breach of these Terms.</p>
                        <p class="text-gray-700 dark:text-gray-300">Upon termination, your right to use the Service will immediately cease. If you wish to terminate your account, you may simply discontinue using the Service or contact us to request account deletion.</p>
                        <p class="text-gray-700 dark:text-gray-300">All provisions of these Terms which by their nature should survive termination shall survive, including ownership provisions, warranty disclaimers, indemnity, and limitations of liability.</p>
                    </div>
                </section>

                <!-- Section 11: Modifications -->
                <section id="modifications" class="scroll-mt-28 bg-white dark:bg-gray-900/40 rounded-2xl p-6 lg:p-8 border border-gray-200 dark:border-gray-800 hover:border-gray-400 dark:hover:border-gray-600 transition-all duration-300 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 rounded-xl text-xl font-bold shadow-sm">11</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Changes to Terms</h2>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">We reserve the right, at our sole discretion, to modify or replace these Terms at any time. If a revision is material, we will make reasonable efforts to provide at least 30 days' notice prior to any new terms taking effect. What constitutes a material change will be determined at our sole discretion.</p>
                        <p class="text-gray-700 dark:text-gray-300">By continuing to access or use our Service after those revisions become effective, you agree to be bound by the revised terms. If you do not agree to the new terms, please stop using the Service.</p>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span>You are advised to review these Terms periodically for changes.</span>
                        </div>
                    </div>
                </section>

                <!-- Section 12: Contact (Enhanced) -->
                <section id="contact" class="scroll-mt-28 bg-gradient-to-br from-violet-50 to-indigo-50 dark:from-violet-950/30 dark:to-indigo-950/30 rounded-2xl p-8 border border-violet-200 dark:border-violet-800 shadow-sm">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="w-11 h-11 flex items-center justify-center bg-violet-200 dark:bg-violet-800/60 text-violet-700 dark:text-violet-300 rounded-xl text-xl font-bold shadow-sm">12</div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Contact Us</h2>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 mb-5">
                        If you have any questions, concerns, or requests regarding these Terms of Service, please contact us:
                    </p>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="bg-white/60 dark:bg-gray-800/40 rounded-xl p-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Email</p>
                            <a href="mailto:legal@bugbusterblog.com" class="text-violet-600 hover:text-violet-700 font-medium">legal@bugbusterblog.com</a>
                        </div>
                        <div class="bg-white/60 dark:bg-gray-800/40 rounded-xl p-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Mail (Legal Notices)</p>
                            <p class="text-gray-700 dark:text-gray-300 text-sm">BugBusterBlog, Attn: Legal Department, 123 Tech Street, San Francisco, CA 94107</p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Acceptance Checkbox & CTA -->
            <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-800">
                <div class="bg-gray-100 dark:bg-gray-800/50 rounded-2xl p-6 text-center">
                    <p class="text-gray-700 dark:text-gray-300 mb-4">By using BugBusterBlog, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service.</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-violet-600 hover:bg-violet-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            I Agree & Continue
                        </a>
                        <a href="#" class="inline-flex items-center gap-2 px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-all duration-200">
                            Download PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer note -->
            <div class="mt-12 text-center text-xs text-gray-400 border-t border-gray-200 dark:border-gray-800 pt-8">
                <p>BugBusterBlog — Where bugs meet solutions, and clarity meets commitment.</p>
                <p class="mt-1">These Terms were last updated on {{ now()->format('F j, Y') }} and supersede all previous versions.</p>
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
        :focus-visible {
            outline: 2px solid #8b5cf6;
            outline-offset: 2px;
            border-radius: 8px;
        }
    </style>
</x-app-layout>
