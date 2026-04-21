@props(['message' => 'Are you sure you want to delete this? This action cannot be undone.'])

<div
    x-data="{ 
        show: false, 
        formEl: null,
        open(form) {
            this.formEl = form;
            this.show = true;
        },
        confirm() {
            if (this.formEl) {
                this.formEl.submit();
            }
            this.show = false;
        }
    }"
    x-on:open-delete-modal.window="open($event.detail.form)"
    x-cloak
>
    {{-- Backdrop --}}
    <div
        class="fixed inset-0 z-[60] bg-gray-900/60 backdrop-blur-sm"
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="show = false"
    ></div>

    {{-- Modal Box --}}
    <div
        class="fixed inset-0 z-[70] flex items-center justify-center p-4 pointer-events-none"
        x-show="show"
    >
        <div
            class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 pointer-events-auto"
            x-show="show"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 sm:scale-100"
            x-transition:leave-end="opacity-0 sm:scale-95"
            @click.away="show = false"
        >
            <div class="flex flex-col items-center text-center">
                {{-- Warning Icon --}}
                <div class="flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-5">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                </div>

                <h3 class="text-xl font-bold text-gray-900 mb-2">Are you sure?</h3>
                <p class="text-gray-500 text-sm mb-8">{{ $message }}</p>

                <div class="flex gap-4 w-full">
                    <button
                        @click="show = false"
                        type="button"
                        class="flex-1 px-6 py-3 rounded-xl border border-gray-200 text-gray-700 font-semibold hover:bg-gray-50 transition"
                    >
                        Cancel
                    </button>
                    <button
                        @click="confirm()"
                        type="button"
                        class="flex-1 px-6 py-3 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition shadow-sm hover:shadow"
                    >
                        Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
