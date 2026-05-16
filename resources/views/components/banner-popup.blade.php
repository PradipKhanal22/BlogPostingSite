@props(['banners' => collect()])

@if($banners->isNotEmpty())
    <div
        x-data="{
            open: false,
            current: 0,
            interval: null,
            init() {
                const navigationEntry = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
                const isReload = (navigationEntry && navigationEntry.type === 'reload') || (performance.navigation && performance.navigation.type === 1);

                if (isReload) {
                    sessionStorage.removeItem('homepagePopupShown');
                }

                if (!sessionStorage.getItem('homepagePopupShown')) {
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
                sessionStorage.setItem('homepagePopupShown', 'true');
                this.stopAutoSlide();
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
                this.interval = setInterval(() => this.next(), 4500);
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
            class="fixed inset-0 z-[120] bg-slate-950/70 backdrop-blur-md"
            @click="close()"
            aria-hidden="true"
        ></div>

        <!-- Close Button - Outside Banner, Top-Right Corner, Red -->
        <template x-if="open">
            <button
                type="button"
                x-show="open"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-75"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-75"
                class="fixed z-[140] cursor-pointer group"
                :class="{
                    'top-4 right-4 sm:top-6 sm:right-6 lg:top-8 lg:right-8': true
                }"
                @click="close()"
                aria-label="Close banner popup"
            >
                <div class="relative">
                    <!-- Outer ring pulse effect -->
                    <div class="absolute inset-0 rounded-full bg-red-500/30 animate-ping opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <!-- Button background -->
                    <div class="relative flex h-10 w-10 sm:h-12 sm:w-12 lg:h-14 lg:w-14 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-600 shadow-lg shadow-red-500/30 hover:shadow-red-500/50 transition-all duration-300 hover:scale-105 active:scale-95">
                        <!-- Inner glow -->
                        <div class="absolute inset-0 rounded-full bg-white/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <!-- X Icon -->
                        <svg class="h-5 w-5 sm:h-6 sm:w-6 lg:h-7 lg:w-7 text-white drop-shadow-md" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <!-- Tooltip text on hover (desktop only) -->
                    <span class="absolute -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap text-xs font-medium text-white bg-gray-900/90 px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none hidden sm:block">
                        Close (ESC)
                    </span>
                </div>
            </button>
        </template>

        <!-- Banner Modal -->
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-6"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-6"
            class="fixed inset-0 z-[130] flex items-center justify-center px-3 py-4 sm:px-6 sm:py-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="homepage-banner-title"
        >
            <div class="relative w-full max-w-5xl overflow-hidden rounded-2xl sm:rounded-3xl bg-slate-950 shadow-2xl max-h-[80vh] sm:max-h-[85vh] lg:max-w-3xl xl:max-w-4xl">
                <!-- Banner content container -->
                <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl">
                    @foreach($banners as $banner)
                        <article
                            x-show="current === {{ $loop->index }}"
                            x-transition.opacity.duration.400ms
                            class="relative flex items-center justify-center bg-slate-950"
                        >
                            <div class="relative flex h-[55vh] w-full items-center justify-center overflow-hidden bg-gradient-to-br from-slate-900 to-slate-950 sm:h-[65vh] md:h-[70vh] lg:h-[58vh] xl:h-[62vh]">
                                <img
                                    src="{{ asset('storage/' . $banner->image) }}"
                                    alt="{{ $banner->title }}"
                                    class="h-full w-full object-contain lg:object-cover transition-transform duration-700 ease-out"
                                    :class="{ 'scale-105': current === {{ $loop->index }} }"
                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                >
                                <!-- Gradient overlay for better text readability -->
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent pointer-events-none"></div>
                            </div>
                        </article>
                    @endforeach

                    <!-- Navigation Arrows - Left -->
                    <button
                        type="button"
                        class="absolute left-3 top-1/2 z-20 -translate-y-1/2 inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur-sm transition-all duration-200 hover:bg-black/60 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white/50"
                        @click="prev()"
                        aria-label="Previous banner"
                    >
                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <!-- Navigation Arrows - Right -->
                    <button
                        type="button"
                        class="absolute right-3 top-1/2 z-20 -translate-y-1/2 inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-full bg-black/40 text-white backdrop-blur-sm transition-all duration-200 hover:bg-black/60 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white/50"
                        @click="next()"
                        aria-label="Next banner"
                    >
                        <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Dots Indicator -->
                    <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-black/40 px-2.5 py-1.5 backdrop-blur-sm sm:bottom-5 sm:gap-2 sm:px-3 sm:py-2">
                        @foreach($banners as $dotBanner)
                            <button
                                type="button"
                                class="rounded-full transition-all duration-300"
                                :class="current === {{ $loop->index }}
                                    ? 'w-6 sm:w-7 h-1.5 sm:h-2 bg-white'
                                    : 'w-1.5 sm:w-2 h-1.5 sm:h-2 bg-white/40 hover:bg-white/70'"
                                @click="goTo({{ $loop->index }})"
                                :aria-label="'Go to banner ' + ({{ $loop->iteration }})"
                            ></button>
                        @endforeach
                    </div>

                    <!-- Banner Counter -->
                    <div class="absolute top-4 right-4 z-20 rounded-full bg-black/40 px-2.5 py-1 text-xs font-medium text-white/80 backdrop-blur-sm sm:top-5 sm:right-5 sm:px-3 sm:py-1 sm:text-sm">
                        <span x-text="current + 1"></span> / {{ $banners->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Prevent body scroll when modal is open */
        [x-cloak] {
            display: none !important;
        }

        /* Smooth image transitions */
        .transition-transform {
            transition-property: transform;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 700ms;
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
        }

        /* Ensure z-index hierarchy */
        .z-120 {
            z-index: 120;
        }
        .z-130 {
            z-index: 130;
        }
        .z-140 {
            z-index: 140;
        }
    </style>
@endif
