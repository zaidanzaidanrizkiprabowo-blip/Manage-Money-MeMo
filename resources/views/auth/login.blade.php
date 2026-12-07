<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-display text-xl font-bold text-text">Masuk ke DompetKu</h1>
        <p class="text-xs text-text/75 mt-1">Kelola transaksi, dompet, dan budget harian Anda.</p>
    </div>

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
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded bg-bg/60 border-muted text-accent focus:ring-[#7D66B8] focus:ring-offset-surface" name="remember">
                <span class="ms-2 text-sm text-text/85">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between gap-3 mt-6 pt-4 border-t border-muted/50">
            @if (Route::has('password.request'))
                <a class="underline decoration-[#7D66B8] text-sm font-medium text-text/85 hover:text-text rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-auto">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="mt-4 text-center text-xs text-text/75">
                Belum punya akun?
                <a class="underline decoration-[#7D66B8] font-medium text-text hover:text-accent rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8]" href="{{ route('register') }}">
                    Daftar sekarang
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
