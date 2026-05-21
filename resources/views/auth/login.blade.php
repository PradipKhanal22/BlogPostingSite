<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6" x-data="socialAuth()">
        <div class="text-center text-sm text-gray-500">Or continue with</div>
        <div class="mt-3 flex gap-3 justify-center">
            <button @click="open('github')" :disabled="loading" class="inline-flex items-center px-4 py-2 border rounded-md text-sm bg-white hover:bg-gray-50 disabled:opacity-50">
                <img src="/images/icons/github.svg" alt="GitHub" class="w-5 h-5 me-2" />
                <span x-text="loading && provider === 'github' ? 'Opening…' : 'GitHub'"></span>
            </button>
            <button @click="open('google')" :disabled="loading" class="inline-flex items-center px-4 py-2 border rounded-md text-sm bg-white hover:bg-gray-50 disabled:opacity-50">
                <img src="/images/icons/google.svg" alt="Google" class="w-5 h-5 me-2" />
                <span x-text="loading && provider === 'google' ? 'Opening…' : 'Google'"></span>
            </button>
        </div>
    </div>

    <script>
    function socialAuth(){
        return {
            loading: false,
            provider: null,
            open(provider){
                this.loading = true;
                this.provider = provider;
                const width = 600, height = 700;
                const left = (screen.width/2)-(width/2);
                const top = (screen.height/2)-(height/2);
                const url = `{{ url('auth') }}/${provider}`;
                const popup = window.open(url, 'oauth_'+provider, `width=${width},height=${height},left=${left},top=${top}`);

                const handleMessage = (e) => {
                    if (!e.data || e.data.type !== 'social_auth') return;
                    if (e.data.status === 'success') {
                        window.location.reload();
                    } else {
                        this.loading = false;
                    }
                    window.removeEventListener('message', handleMessage);
                };

                window.addEventListener('message', handleMessage);

                const pollTimer = setInterval(()=>{
                    if (!popup || popup.closed) {
                        clearInterval(pollTimer);
                        this.loading = false;
                    }
                }, 500);
            }
        }
    }
    </script>
</x-guest-layout>
