@if(session('success') || session('error') || session('status'))
    <div x-data="{
             show: true,
             progress: 100,
             type: '{{ session('success') ? 'success' : (session('error') ? 'error' : 'status') }}',
             message: '{{ addslashes(session('success') ?? session('error') ?? session('status')) }}',
             init() {
                 setTimeout(() => {
                     let interval = setInterval(() => {
                         this.progress -= 1;
                         if (this.progress <= 0) {
                             clearInterval(interval);
                             this.show = false;
                         }
                     }, 30); // 30ms * 100 = 3000ms
                 }, 100);
             }
         }"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-x-full opacity-0"
         x-transition:enter-end="transform translate-x-0 opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="transform translate-x-0 opacity-100"
         x-transition:leave-end="transform translate-x-full opacity-0"
         class="fixed top-24 right-6 z-[100] w-80 bg-white rounded-xl shadow-2xl border border-gray-100 overflow-hidden"
         style="display: none;">
         
        <div class="p-4 flex items-start gap-3">
            <div class="shrink-0 mt-0.5">
                <template x-if="type === 'success'">
                    <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                </template>
                <template x-if="type === 'error'">
                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                </template>
                <template x-if="type === 'status'">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </template>
            </div>
            
            <div class="flex-1 min-w-0">
                <h3 class="text-sm font-bold text-gray-900" x-text="type === 'success' ? 'Success' : (type === 'error' ? 'Error' : 'Notification')"></h3>
                <p class="mt-1 text-sm text-gray-500 break-words" x-text="message"></p>
            </div>
            
            <button @click="show = false" class="shrink-0 text-gray-400 hover:text-gray-600 transition p-1 rounded-md hover:bg-gray-100">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-full h-1 bg-gray-100">
            <div class="h-full transition-all duration-75 ease-linear"
                 :class="{
                     'bg-green-500': type === 'success',
                     'bg-red-500': type === 'error',
                     'bg-blue-500': type === 'status'
                 }"
                 :style="`width: ${progress}%`"></div>
        </div>
    </div>
@endif
