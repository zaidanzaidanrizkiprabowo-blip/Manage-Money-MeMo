<x-guest-layout>
    <div class="mb-4 text-sm text-text/85 leading-relaxed">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-text bg-accent-soft border border-muted rounded-lg px-3 py-2">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-5 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline decoration-[#7D66B8] text-sm font-medium text-text/85 hover:text-text rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8]">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
