@props(['banners' => collect()])

@if($banners->isNotEmpty())
    <div
        x-data="{
            open: false,
            current: 0,
            interval: null,
            touchStartX: 0,
            touchEndX: 0,
            init() {
                const navigationEntry = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
                const isReload = (navigationEntry && navigationEntry.type === 'reload') || (performance.navigation && performance.navigation.type === 1);

                if (isReload) {
                    sessionStorage.removeItem('homepagePopupShown');
                }

                const popupShown = sessionStorage.getItem('homepagePopupShown');
                if (!popupShown) {
                    this.open = true;
                    sessionStorage.setItem('homepagePopupShown', 'true');
                    this.startAutoSlide();
                }

                window.addEventListener('pageshow', (event) => {
                    if (event.persisted && sessionStorage.getItem('homepagePopupShown')) {
                        this.open = false;
                        this.stopAutoSlide();
                    }
                });
            },
            close() {
                this.open = false;
                this.stopAutoSlide();
                document.body.classList.remove('overflow-hidden');
            },
            next() {
                this.current = (this.current + 1) % {{ $banners->count() }};
                this.restartAutoSlide();
            },
            prev() {
                this.current = (this.current - 1 + {{ $banners->count() }}) % {{ $banners->count() }};
                this.restartAutoSlide();
            },
            goTo(index) {
                this.current = index;
                this.restartAutoSlide();
            },
            startAutoSlide() {
                this.stopAutoSlide();
                this.interval = setInterval(() => this.next(), 5000);
            },
            stopAutoSlide() {
                if (this.interval) {
                    clearInterval(this.interval);
                    this.interval = null;
                }
            },
            restartAutoSlide() {
                this.stopAutoSlide();
                if (this.open) {
                    this.startAutoSlide();
                }
            },
            handleTouchStart(event) {
                this.touchStartX = event.touches[0].clientX;
            },
            handleTouchEnd(event) {
                this.touchEndX = event.changedTouches[0].clientX;
                const swipeThreshold = 50;
                const diff = this.touchStartX - this.touchEndX;

                if (Math.abs(diff) > swipeThreshold) {
                    if (diff > 0) {
                        this.next();
                    } else {
                        this.prev();
                    }
                    this.restartAutoSlide();
                }
            }
        }"
        x-init="init()"
        x-effect="open ? document.body.classList.add('overflow-hidden') : document.body.classList.remove('overflow-hidden')"
        x-on:keydown.escape.window="close()"
        x-cloak
    >
        <!-- Backdrop overlay -->
        <div
            x-show="open"
            x-transition.opacity.duration.300ms
            class="fixed inset-0 z-[120] bg-black/80 backdrop-blur-sm"
            @click="close()"
            aria-hidden="true"
        ></div>

        <!-- Banner Modal -->
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="fixed inset-0 z-[130] flex items-center justify-center p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="banner-popup-title"
            @touchstart="handleTouchStart($event)"
            @touchend="handleTouchEnd($event)"
        >
            <div class="relative w-full max-w-5xl overflow-visible lg:max-w-4xl xl:max-w-5xl">
                <!-- Close Button - Prominent Red, Outside Banner -->
                <button
                    type="button"
                    x-show="open"
                    x-transition:enter="transition ease-out duration-300 delay-100"
                    x-transition:enter-start="opacity-0 scale-50"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-50"
                    class="absolute -top-3 -right-3 z-[150] cursor-pointer group sm:-top-4 sm:-right-4 lg:-top-5 lg:-right-5"
                    @click="close()"
                    aria-label="Close banner popup"
                >
                    <div class="relative">
                        <!-- Pulse ring effect -->
                        <div class="absolute inset-0 rounded-full bg-red-500/40 animate-ping opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <!-- Main button -->
                        <div class="relative flex h-10 w-10 sm:h-12 sm:w-12 lg:h-14 lg:w-14 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-600 shadow-lg shadow-red-500/50 transition-all duration-300 hover:scale-110 active:scale-95 border-2 border-white/20 hover:border-white/40">
                            <svg class="h-5 w-5 sm:h-6 sm:w-6 lg:h-7 lg:w-7 text-white drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <!-- Tooltip -->
                        <span class="absolute -top-10 left-1/2 -translate-x-1/2 whitespace-nowrap text-xs font-medium text-white bg-gray-900/95 px-3 py-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none shadow-lg hidden sm:block">
                            Press ESC or click to close
                        </span>
                    </div>
                </button>

                <!-- Banner Container -->
                <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-slate-900 to-slate-950 shadow-2xl shadow-black/50">
                    <!-- Banner Content -->
                    <div class="relative">
                        @foreach($banners as $banner)
                            <article
                                x-show="current === {{ $loop->index }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 scale-105"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-105"
                                class="relative flex items-center justify-center"
                            >
                                <div class="relative flex h-[45vh] w-full items-center justify-center overflow-hidden sm:h-[55vh] md:h-[60vh] lg:h-[65vh] xl:h-[70vh]">
                                    <img
                                        src="{{ asset('storage/' . $banner->image) }}"
                                        alt="{{ $banner->title }}"
                                        class="h-full w-full object-contain transition-transform duration-1000 ease-out"
                                        :class="{ 'scale-110': current === {{ $loop->index }} }"
                                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                    >
                                    <!-- Gradient overlays for better aesthetics -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>
                                    <div class="absolute inset-0 bg-gradient-to-r from-black/20 via-transparent to-black/20 pointer-events-none"></div>

                                    <!-- Optional: Banner Title Overlay (if title exists) -->
                                    @if($banner->title)
                                        <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-6 lg:p-8 bg-gradient-to-t from-black/80 to-transparent">
                                            <h3 class="text-white text-lg sm:text-xl lg:text-2xl font-bold drop-shadow-lg">{{ $banner->title }}</h3>
                                            @if($banner->description)
                                                <p class="text-white/80 text-sm sm:text-base mt-1 sm:mt-2">{{ $banner->description }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach

                        <!-- Navigation Arrows - Left -->
                        @if($banners->count() > 1)
                            <button
                                type="button"
                                class="absolute left-2 sm:left-3 lg:left-4 top-1/2 z-20 -translate-y-1/2 inline-flex h-8 w-8 sm:h-10 sm:w-10 lg:h-12 lg:w-12 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur-md transition-all duration-200 hover:bg-black/70 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-white/60 active:scale-95"
                                @click="prev()"
                                aria-label="Previous banner"
                            >
                                <svg class="h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>

                            <!-- Navigation Arrows - Right -->
                            <button
                                type="button"
                                class="absolute right-2 sm:right-3 lg:right-4 top-1/2 z-20 -translate-y-1/2 inline-flex h-8 w-8 sm:h-10 sm:w-10 lg:h-12 lg:w-12 items-center justify-center rounded-full bg-black/50 text-white backdrop-blur-md transition-all duration-200 hover:bg-black/70 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-white/60 active:scale-95"
                                @click="next()"
                                aria-label="Next banner"
                            >
                                <svg class="h-4 w-4 sm:h-5 sm:w-5 lg:h-6 lg:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>

                            <!-- Dots Indicator -->
                            <div class="absolute bottom-3 sm:bottom-4 lg:bottom-6 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1.5 sm:gap-2 lg:gap-2.5 rounded-full bg-black/50 px-3 py-1.5 sm:px-4 sm:py-2 backdrop-blur-md">
                                @foreach($banners as $dotBanner)
                                    <button
                                        type="button"
                                        class="rounded-full transition-all duration-300"
                                        :class="current === {{ $loop->index }}
                                            ? 'w-5 sm:w-6 lg:w-8 h-1.5 sm:h-2 bg-white shadow-lg'
                                            : 'w-1.5 h-1.5 sm:w-2 sm:h-2 lg:w-2.5 lg:h-2.5 bg-white/40 hover:bg-white/70'"
                                        @click="goTo({{ $loop->index }})"
                                        :aria-label="'Go to banner ' + ({{ $loop->iteration }})"
                                    ></button>
                                @endforeach
                            </div>

                            <!-- Banner Counter -->
                            <div class="absolute top-3 sm:top-4 lg:top-6 right-3 sm:right-4 lg:right-6 z-20 rounded-full bg-black/50 px-2.5 py-1 sm:px-3 sm:py-1.5 text-xs sm:text-sm font-semibold text-white backdrop-blur-md">
                                <span x-text="current + 1"></span> / {{ $banners->count() }}
                            </div>
                        @endif

                        <!-- Auto-slide pause indicator (visible on hover) -->
                        <div class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="rounded-full bg-black/50 px-2 py-1 text-[10px] sm:text-xs text-white/70 backdrop-blur-md">
                                <span x-show="interval !== null">● Auto-sliding</span>
                                <span x-show="interval === null">⏸ Paused</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Swipe instruction for mobile -->
                <div class="absolute -bottom-8 left-1/2 -translate-x-1/2 text-center text-xs text-white/50 whitespace-nowrap sm:hidden">
                    ← Swipe to navigate →
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Hide Alpine.js initial state */
        [x-cloak] {
            display: none !important;
        }

        /* Smooth image transitions */
        .transition-transform {
            transition-property: transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Better focus styles for accessibility */
        button:focus-visible {
            outline: 2px solid #ef4444;
            outline-offset: 2px;
        }

        /* Mobile touch optimizations */
        @media (max-width: 640px) {
            button {
                cursor: pointer;
                -webkit-tap-highlight-color: transparent;
            }

            /* Improve touch targets */
            .absolute button {
                min-width: 44px;
                min-height: 44px;
            }
        }

        /* Prevent body scroll */
        body.overflow-hidden {
            overflow: hidden;
            padding-right: var(--scrollbar-width, 0px);
        }

        /* Custom scrollbar width detection */
        .overflow-hidden {
            --scrollbar-width: 0px;
        }

        /* Smooth hover transitions */
        .group:hover .group-hover\:opacity-100 {
            transition-delay: 100ms;
        }

        /* Animation for active dot */
        @keyframes dotPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .bg-white.shadow-lg {
            animation: dotPulse 1s ease-in-out infinite;
        }
    </style>
@endif
