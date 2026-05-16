<x-app-layout>
    <div class="bg-white">
        <!-- Enhanced Hero Section -->
        <div class="relative min-h-screen flex items-center bg-gradient-to-br from-indigo-950 via-indigo-900 to-purple-950 overflow-hidden">
            <!-- Multiple layered backgrounds -->
            <div class="absolute inset-0 opacity-30">
                <div class="absolute top-10 left-10 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
                <div class="absolute top-40 right-20 w-96 h-96 bg-indigo-400 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
                <div class="absolute bottom-20 left-1/3 w-80 h-80 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
            </div>

            <!-- Subtle grid overlay -->
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:60px_60px]"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-20">
                <div class="text-center max-w-4xl mx-auto">
                    <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 mb-8 text-sm font-medium text-indigo-100">
                        <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>
                        ✨ Since 2024
                    </div>

                    <h1 class="text-6xl md:text-7xl lg:text-8xl font-black tracking-tighter text-white leading-none mb-8">
                        Ideas that<br>
                        <span class="bg-gradient-to-r from-indigo-300 via-purple-300 to-pink-300 bg-clip-text text-transparent">Shape Tomorrow</span>
                    </h1>

                    <p class="text-2xl text-indigo-100 max-w-2xl mx-auto leading-relaxed mb-12">
                        A premium platform where thought leaders, developers, and creators share meaningful stories with the world.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-5 justify-center items-center">
                        <a href="{{ route('register') }}"
                           class="group inline-flex items-center justify-center px-8 py-4 bg-white text-indigo-700 font-semibold text-lg rounded-2xl hover:bg-indigo-50 transition-all duration-300 shadow-xl hover:shadow-2xl hover:-translate-y-0.5">
                            Join the Community
                            <span class="ml-3 transition-transform group-hover:translate-x-1">→</span>
                        </a>
                        <a href="#mission"
                           class="inline-flex items-center justify-center px-8 py-4 border-2 border-white/60 hover:border-white text-white font-semibold text-lg rounded-2xl transition-all backdrop-blur-sm">
                            Our Mission
                        </a>
                    </div>

                    <div class="mt-16 flex items-center justify-center gap-8 text-sm text-indigo-200">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xl font-bold text-white">10k+</span>
                            <span>Monthly Readers</span>
                        </div>
                        <div class="h-5 w-px bg-white/30"></div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xl font-bold text-white">250+</span>
                            <span>Expert Writers</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Scroll Indicator -->
            <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/60">
                <div class="text-xs tracking-widest font-medium">SCROLL TO EXPLORE</div>
                <div class="w-5 h-9 border border-white/40 rounded-full flex justify-center pt-2">
                    <div class="w-1 h-2 bg-white rounded-full animate-scroll"></div>
                </div>
            </div>
        </div>

        <!-- Mission Section -->
        <div id="mission" class="py-28 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                    <!-- Left Content -->
                    <div class="lg:col-span-6 space-y-10">
                        <div>
                            <span class="px-5 py-2 rounded-3xl bg-indigo-100 text-indigo-700 text-sm font-semibold tracking-wider">OUR PURPOSE</span>
                            <h2 class="text-5xl md:text-6xl font-bold text-gray-900 mt-6 leading-tight">
                                Knowledge should be <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">beautifully shared</span>.
                            </h2>
                        </div>

                        <p class="text-2xl text-gray-600 leading-relaxed max-w-lg">
                            Founded in 2024, we created a space where depth matters more than clicks.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-8">
                            <div class="space-y-8">
                                @foreach([
                                    ['num' => '01', 'title' => 'Depth Over Hype', 'desc' => 'Long-form, well-researched content that actually teaches.'],
                                    ['num' => '02', 'title' => 'Community Owned', 'desc' => 'Writers and readers shape the direction of the platform.']
                                ] as $item)
                                <div class="flex gap-6">
                                    <div class="text-5xl font-black text-indigo-100 tabular-nums">{{$item['num']}}</div>
                                    <div>
                                        <h4 class="font-semibold text-xl text-gray-900">{{$item['title']}}</h4>
                                        <p class="text-gray-600 mt-2">{{$item['desc']}}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Right Image -->
                    <div class="lg:col-span-6 mt-16 lg:mt-0">
                        <div class="relative">
                            <div class="absolute -inset-8 bg-gradient-to-br from-indigo-500/20 to-purple-600/20 rounded-[3rem] -rotate-3"></div>
                            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=85"
                                 alt="Our diverse team collaborating in a bright modern office"
                                 class="relative rounded-3xl shadow-2xl w-full aspect-[4/3] object-cover">
                            <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-xl p-6 max-w-[220px]">
                                <div class="flex items-center gap-4">
                                    <div class="text-emerald-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894L18 21H6l-2.236-8.106A2 2 0 015.236 10H10" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-500">Trusted by creators at</div>
                                        <div class="flex gap-4 text-xl font-semibold text-gray-900 mt-1">
                                            <div>Meta</div>
                                            <div>Vercel</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Story Timeline -->
        <div class="py-24 bg-gradient-to-b from-gray-50 to-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="px-5 py-2 bg-indigo-100 text-indigo-700 rounded-3xl text-sm font-medium">OUR JOURNEY</span>
                    <h2 class="text-5xl font-bold text-gray-900 mt-4">From Coffee Shop to Global Platform</h2>
                </div>

                <div class="max-w-4xl mx-auto relative">
                    <!-- Vertical Line -->
                    <div class="absolute left-1/2 top-8 bottom-8 w-px bg-gradient-to-b from-transparent via-indigo-300 to-transparent"></div>

                    <div class="space-y-24">
                        @foreach([
                            ['year' => '2024', 'title' => 'The Spark', 'desc' => 'Born from a frustration with shallow tech content.', 'align' => 'left'],
                            ['year' => '2025', 'title' => 'Community Ignition', 'desc' => 'Grew to 50k monthly readers and 180+ writers.', 'align' => 'right'],
                            ['year' => '2026', 'title' => 'Present Day', 'desc' => 'Building the most respected knowledge platform in tech.', 'align' => 'left']
                        ] as $milestone)
                        <div class="relative flex {{ $milestone['align'] === 'left' ? 'justify-start' : 'justify-end' }}">
                            <div class="{{ $milestone['align'] === 'left' ? 'pr-12 text-right max-w-md' : 'pl-12 max-w-md' }}">
                                <div class="inline-block px-6 py-2 bg-white shadow rounded-2xl mb-4 text-indigo-600 font-mono text-sm font-bold border border-indigo-100">
                                    {{ $milestone['year'] }}
                                </div>
                                <h3 class="text-3xl font-bold text-gray-900">{{ $milestone['title'] }}</h3>
                                <p class="text-gray-600 mt-3 text-lg">{{ $milestone['desc'] }}</p>
                            </div>

                            <!-- Dot -->
                            <div class="absolute left-1/2 top-6 -translate-x-1/2 w-5 h-5 border-4 border-white bg-indigo-600 rounded-full shadow-lg"></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Stats -->
        <div class="bg-gradient-to-br from-indigo-700 to-purple-800 py-20 text-white">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-10 text-center">
                @foreach([
                    ['count' => '12400', 'label' => 'Monthly Readers', 'suffix' => '+'],
                    ['count' => '285', 'label' => 'Active Writers'],
                    ['count' => '68', 'label' => 'Countries Reached'],
                    ['count' => '1240', 'label' => 'Articles Published']
                ] as $stat)
                <div class="stat-item">
                    <div class="text-6xl md:text-7xl font-black tabular-nums" data-count="{{ $stat['count'] }}">0</div>
                    <div class="text-indigo-200 mt-3 text-lg font-medium">{{ $stat['label'] }}{{ $stat['suffix'] ?? '' }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Values -->
        <div class="py-28 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-5xl font-bold text-gray-900">Our Values</h2>
                    <p class="text-xl text-gray-600 mt-4 max-w-md mx-auto">These aren’t just words on a wall — they guide every article we publish.</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach([
                        ['icon' => '🔍', 'title' => 'Intellectual Honesty', 'color' => 'indigo', 'desc' => 'We value truth and nuance over sensationalism.'],
                        ['icon' => '🌍', 'title' => 'Radical Inclusivity', 'color' => 'purple', 'desc' => 'Every voice deserves to be heard — regardless of background.'],
                        ['icon' => '🚀', 'title' => 'Future First', 'color' => 'cyan', 'desc' => 'We write for builders shaping tomorrow, today.']
                    ] as $value)
                    <div class="group p-10 rounded-3xl border border-gray-100 hover:border-{{ $value['color'] }}-200 hover:shadow-2xl transition-all duration-500">
                        <div class="text-6xl mb-8 transition-transform group-hover:scale-125 w-fit">{{ $value['icon'] }}</div>
                        <h3 class="text-3xl font-bold mb-4">{{ $value['title'] }}</h3>
                        <p class="text-gray-600 text-[17px] leading-relaxed">{{ $value['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Team -->
        <div class="py-24 bg-gray-950 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-5xl font-bold">Meet the Humans</h2>
                    <p class="text-indigo-400 mt-3">The curious minds behind the platform</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($admins as $admin)
                    <div class="group">
                        <div class="relative overflow-hidden rounded-3xl mb-6 aspect-square">
                            <img src="{{ $admin->profile_image ? asset('storage/' . $admin->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($admin->name).'&size=400&background=6366F1&color=fff' }}"
                                 alt="{{ $admin->name }}"
                                 class="w-full h-full object-cover transition-all duration-700 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all"></div>
                        </div>
                        <h4 class="font-semibold text-2xl">{{ $admin->name }}</h4>
                        <p class="text-indigo-400">{{ ucfirst($admin->role) }}</p>
                        <p class="text-sm text-gray-400 mt-1">Member since {{ $admin->created_at->format('M Y') }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Final CTA -->
        <div class="relative py-32 bg-gradient-to-br from-violet-600 via-indigo-600 to-purple-700 overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff30_1px,transparent_1px)] bg-[length:40px_40px]"></div>

            <div class="max-w-3xl mx-auto text-center px-6 relative z-10">
                <h2 class="text-5xl md:text-6xl font-bold text-white tracking-tighter leading-none">
                    Your story belongs here
                </h2>
                <p class="text-2xl text-white/80 mt-8">
                    Whether you're a seasoned expert or just starting your journey — there's space for your voice.
                </p>
                <div class="mt-12">
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-10 py-5 rounded-2xl bg-white text-violet-700 font-bold text-xl hover:scale-105 transition-all shadow-2xl">
                        Start Writing Today
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Animations & Counter Script -->
    <script>
        // Counter Animation — animates every time the counters enter the viewport
        (function() {
            const counters = document.querySelectorAll('.stat-item [data-count]');

            function animateCounter(el, duration = 1200) {
                const target = parseInt(el.getAttribute('data-count'), 10) || 0;
                const startTime = performance.now();
                el.textContent = '0';
                el.setAttribute('data-animating', 'true');

                function step(now) {
                    const elapsed = now - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const current = Math.floor(progress * target);
                    el.textContent = current.toLocaleString();
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.textContent = target.toLocaleString();
                        el.removeAttribute('data-animating');
                    }
                }

                requestAnimationFrame(step);
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    const el = entry.target;
                    if (entry.isIntersecting) {
                        if (!el.getAttribute('data-animating')) {
                            animateCounter(el);
                        }
                    } else {
                        // reset so it will animate again on next enter
                        el.textContent = '0';
                        el.removeAttribute('data-animating');
                    }
                });
            }, { threshold: 0.6 });

            counters.forEach(el => {
                el.textContent = '0';
                observer.observe(el);
            });
        })();
    </script>

    <style>
        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(80px, -60px) scale(1.15); }
            66% { transform: translate(-50px, 70px) scale(0.95); }
        }

        .animate-blob { animation: blob 25s infinite linear; }
        .animation-delay-2000 { animation-delay: 8s; }
        .animation-delay-4000 { animation-delay: 15s; }

        @keyframes scroll {
            0% { transform: translateY(0); }
            100% { transform: translateY(20px); }
        }

        .animate-scroll { animation: scroll 1.8s infinite; }
    </style>
</x-app-layout>
