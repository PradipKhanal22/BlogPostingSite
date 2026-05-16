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
        <div
            x-show="open"
            x-transition.opacity.duration.300ms
            class="fixed inset-0 z-[120] bg-slate-950/35 backdrop-blur-[24px] backdrop-saturate-150"
            @click="close()"
            aria-hidden="true"
        ></div>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="fixed inset-0 z-[130] flex items-center justify-center px-2 py-3 sm:px-6 sm:py-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="homepage-banner-title"
        >
            <div class="relative w-full max-w-5xl lg:max-w-3xl xl:max-w-4xl">
                <button
                    type="button"
                    class="absolute -right-1 -top-1 z-30 inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/15 text-white shadow-lg backdrop-blur-md transition hover:bg-white/25 focus:outline-none focus:ring-2 focus:ring-white/70 sm:-right-3 sm:-top-3"
                    @click="close()"
                    aria-label="Close banner popup"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="relative overflow-hidden rounded-[1.25rem] border border-white/10 bg-slate-950 shadow-[0_30px_120px_rgba(15,23,42,0.55)] max-h-[72vh] sm:rounded-[1.75rem] sm:max-h-[85vh]">
                    @foreach($banners as $banner)
                        <article
                            x-show="current === {{ $loop->index }}"
                            x-transition.opacity.duration.400ms
                            class="relative flex items-center justify-center bg-slate-950"
                        >
                            <div class="relative flex h-[50vh] w-full items-center justify-center overflow-hidden bg-slate-950 sm:h-[75vh] md:h-[72vh] lg:h-[56vh] xl:h-[58vh]">
                                <img
                                    src="{{ asset('storage/' . $banner->image) }}"
                                    alt="{{ $banner->title }}"
                                    class="h-full w-full object-contain lg:object-cover"
                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/35 via-transparent to-transparent pointer-events-none"></div>
                            </div>
                        </article>
                    @endforeach

                    <button
                        type="button"
                        class="absolute left-2 top-1/2 z-20 -translate-y-1/2 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur-md transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/70"
                        @click="prev()"
                        aria-label="Previous banner"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        class="absolute right-2 top-1/2 z-20 -translate-y-1/2 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur-md transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/70"
                        @click="next()"
                        aria-label="Next banner"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div class="absolute bottom-3 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2 rounded-full bg-slate-950/50 px-2.5 py-1.5 backdrop-blur-md sm:bottom-4 sm:gap-2.5 sm:px-3 sm:py-2">
                        @foreach($banners as $dotBanner)
                            <button
                                type="button"
                                class="h-1.5 rounded-full transition-all duration-300"
                                :class="current === {{ $loop->index }} ? 'w-6 bg-white' : 'w-1.5 bg-white/35 hover:bg-white/60'"
                                @click="goTo({{ $loop->index }})"
                                aria-label="Go to banner {{ $loop->iteration }}"
                            ></button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
