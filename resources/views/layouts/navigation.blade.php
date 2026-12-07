@php
    $txUrl = Route::has('transactions.index') ? route('transactions.index') : route('dashboard');
    $budgetUrl = Route::has('budgets.index') ? route('budgets.index') : route('dashboard');
    $walletUrl = Route::has('wallets.index') ? route('wallets.index') : route('dashboard');
    $categoryUrl = Route::has('categories.index') ? route('categories.index') : route('dashboard');
@endphp

<!-- Desktop Floating Glass Navigation -->
<nav aria-label="Navigasi Desktop" class="hidden md:block fixed top-3 inset-x-4 lg:inset-x-8 z-40">
    <div class="max-w-7xl mx-auto glass-nav rounded-xl px-4 sm:px-6">
        <div class="flex items-center justify-between h-14">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-display font-bold text-lg tracking-tight text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] rounded-md px-1">
                    <span class="w-2.5 h-2.5 rounded-sm bg-accent border border-muted inline-block"></span>
                    <span>{{ config('app.name', 'DompetKu') }}</span>
                </a>
                <div class="flex items-center gap-1">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="$txUrl" :active="request()->routeIs('transactions.*')">
                        Transaksi
                    </x-nav-link>
                    <x-nav-link :href="$walletUrl" :active="request()->routeIs('wallets.*')">
                        Dompet
                    </x-nav-link>
                    <x-nav-link :href="$categoryUrl" :active="request()->routeIs('categories.*')">
                        Kategori
                    </x-nav-link>
                    <x-nav-link :href="$budgetUrl" :active="request()->routeIs('budgets.*')">
                        Budget
                    </x-nav-link>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    {{ Auth::user()->name }}
                </x-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="min-h-[38px] px-3 py-1.5 rounded-full text-sm font-medium text-text/85 hover:text-text hover:bg-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] transition-colors duration-150">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Floating Glass Top Bar + Toggle Menu -->
<header x-data="{ open: false }" class="md:hidden fixed top-3 inset-x-3 z-40">
    <div class="glass-nav rounded-xl px-4 h-14 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-display font-bold text-base tracking-tight text-text">
            <span class="w-2 h-2 rounded-sm bg-accent border border-muted inline-block"></span>
            <span>{{ config('app.name', 'DompetKu') }}</span>
        </a>
        <div class="flex items-center gap-1.5">
            <a href="{{ $walletUrl }}" class="min-h-[38px] px-3 flex items-center rounded-full text-xs font-semibold {{ request()->routeIs('wallets.*') ? 'bg-accent text-text border border-muted/60' : 'text-text/85 hover:bg-surface' }}">
                Dompet
            </a>
            <button type="button"
                    @click="open = ! open"
                    :aria-expanded="open"
                    aria-label="Buka menu navigasi"
                    class="min-h-[40px] min-w-[40px] inline-flex items-center justify-center rounded-lg text-text hover:bg-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8]">
                <svg x-show="! open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg x-show="open" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Glass Drawer -->
    <div x-show="open"
         x-cloak
         @click.outside="open = false"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="mt-2 glass-nav rounded-xl p-2 space-y-1">
        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            Dashboard
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="$txUrl" :active="request()->routeIs('transactions.*')">
            Transaksi
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="$walletUrl" :active="request()->routeIs('wallets.*')">
            Dompet
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="$categoryUrl" :active="request()->routeIs('categories.*')">
            Kategori
        </x-responsive-nav-link>
        <x-responsive-nav-link :href="$budgetUrl" :active="request()->routeIs('budgets.*')">
            Budget
        </x-responsive-nav-link>
        <div class="border-t border-muted/40 my-1 pt-1">
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                Akun ({{ Auth::user()->name }})
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="block w-full px-3.5 py-2.5 rounded-lg text-start text-sm font-medium text-text/85 hover:text-text hover:bg-surface">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>

<!-- Mobile Bottom Glass Navigation -->
<nav aria-label="Navigasi Utama" class="md:hidden fixed bottom-3 inset-x-3 z-30 glass-nav rounded-xl">
    <div class="grid grid-cols-4 h-16 px-1 gap-1">
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'text-text bg-accent' : 'text-text/80 hover:text-text hover:bg-surface' }}">
            <svg class="w-5 h-5 mb-0.5 {{ request()->routeIs('dashboard') ? 'text-text' : 'text-muted' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9.5Z"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ $txUrl }}"
           class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('transactions.*') ? 'text-text bg-accent' : 'text-text/80 hover:text-text hover:bg-surface' }}">
            <svg class="w-5 h-5 mb-0.5 {{ request()->routeIs('transactions.*') ? 'text-text' : 'text-muted' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
            </svg>
            <span>Transaksi</span>
        </a>

        <a href="{{ $budgetUrl }}"
           class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('budgets.*') ? 'text-text bg-accent' : 'text-text/80 hover:text-text hover:bg-surface' }}">
            <svg class="w-5 h-5 mb-0.5 {{ request()->routeIs('budgets.*') ? 'text-text' : 'text-muted' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z"/>
            </svg>
            <span>Budget</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="flex flex-col items-center justify-center min-h-[44px] rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('profile.*') ? 'text-text bg-accent' : 'text-text/80 hover:text-text hover:bg-surface' }}">
            <svg class="w-5 h-5 mb-0.5 {{ request()->routeIs('profile.*') ? 'text-text' : 'text-muted' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z"/>
            </svg>
            <span>Akun</span>
        </a>
    </div>
</nav>
