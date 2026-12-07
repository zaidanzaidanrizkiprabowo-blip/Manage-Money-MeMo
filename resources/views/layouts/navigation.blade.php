@php
    $txUrl = Route::has('transactions.index') ? route('transactions.index') : route('dashboard');
    $budgetUrl = Route::has('budgets.index') ? route('budgets.index') : route('dashboard');
    $walletUrl = Route::has('wallets.index') ? route('wallets.index') : route('dashboard');
    $categoryUrl = Route::has('categories.index') ? route('categories.index') : route('dashboard');
@endphp

<!-- Desktop Top Navigation -->
<nav class="hidden md:block bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="font-bold text-lg text-teal-600 dark:text-teal-400">
                    {{ config('app.name', 'DompetKu') }}
                </a>
                <div class="flex items-center gap-2">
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

            <div class="flex items-center gap-3">
                <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    {{ Auth::user()->name }}
                </x-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="min-h-[44px] px-3 text-sm text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Top Bar -->
<header class="md:hidden bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 px-4 h-14 flex items-center justify-between">
    <a href="{{ route('dashboard') }}" class="font-bold text-base text-teal-600 dark:text-teal-400">
        {{ config('app.name', 'DompetKu') }}
    </a>
    <div class="flex items-center gap-2">
        <a href="{{ $walletUrl }}" class="min-h-[44px] px-2.5 flex items-center text-sm text-gray-700 dark:text-gray-200">
            Dompet
        </a>
        <a href="{{ $categoryUrl }}" class="min-h-[44px] px-2.5 flex items-center text-sm text-gray-700 dark:text-gray-200">
            Kategori
        </a>
    </div>
</header>

<!-- Mobile Bottom Navigation -->
<nav aria-label="Navigasi Utama" class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800">
    <div class="grid grid-cols-4 h-16">
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center justify-center min-h-[44px] text-xs font-medium {{ request()->routeIs('dashboard') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-600 dark:text-gray-400' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9.5Z"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ $txUrl }}"
           class="flex flex-col items-center justify-center min-h-[44px] text-xs font-medium {{ request()->routeIs('transactions.*') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-600 dark:text-gray-400' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
            </svg>
            <span>Transaksi</span>
        </a>

        <a href="{{ $budgetUrl }}"
           class="flex flex-col items-center justify-center min-h-[44px] text-xs font-medium {{ request()->routeIs('budgets.*') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-600 dark:text-gray-400' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z"/>
            </svg>
            <span>Budget</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="flex flex-col items-center justify-center min-h-[44px] text-xs font-medium {{ request()->routeIs('profile.*') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-600 dark:text-gray-400' }}">
            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z"/>
            </svg>
            <span>Akun</span>
        </a>
    </div>
</nav>
