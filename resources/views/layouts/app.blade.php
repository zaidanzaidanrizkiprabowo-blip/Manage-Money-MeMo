<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#F9DAD0">
        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="apple-touch-icon" href="/icons/icon-192.png">

        <title>{{ $title ?? config('app.name', 'DompetKu') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased text-sm sm:text-base bg-bg text-text overflow-x-hidden selection:bg-accent selection:text-text">
        <div class="min-h-screen pt-20 pb-24 md:pt-20 md:pb-10">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="border-b border-muted bg-surface/85">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Email Verification Banner -->
            @auth
                @if (! auth()->user()->hasVerifiedEmail())
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="rounded-xl border border-muted bg-surface p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div class="text-sm text-text">
                                Email Anda belum diverifikasi. Verifikasi email untuk menambah atau mengubah data keuangan.
                                @if (session('status') === 'verification-link-sent')
                                    <span class="block mt-1 font-semibold text-text underline decoration-accent">
                                        Link verifikasi baru telah dikirim ke email Anda.
                                    </span>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button type="submit" class="min-h-[44px] px-4 py-2 rounded-lg bg-accent hover:brightness-95 active:brightness-90 text-text border border-muted text-sm font-semibold whitespace-nowrap transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] focus-visible:ring-offset-2 focus-visible:ring-offset-bg">
                                    Kirim Ulang Verifikasi
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endauth

            <!-- Flash Status -->
            @if (session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="rounded-xl bg-accent-soft border border-muted px-4 py-3 text-sm font-medium text-text flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-text shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6">
                {{ $slot }}
            </main>
        </div>

        <!-- FAB Tambah Transaksi (hanya jika email terverifikasi) -->
        @auth
            @if (auth()->user()->hasVerifiedEmail())
                @php
                    $createTxUrl = Route::has('transactions.create') ? route('transactions.create') : '#';
                @endphp
                <a href="{{ $createTxUrl }}"
                   aria-label="Tambah Transaksi"
                   class="fixed bottom-24 right-4 md:bottom-6 md:right-6 z-40 flex items-center justify-center w-14 h-14 rounded-full bg-accent hover:brightness-95 active:brightness-90 text-text border border-muted shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] focus-visible:ring-offset-2 focus-visible:ring-offset-bg transition">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </a>
            @endif
        @endauth

        @livewireScripts
        <script>
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            }
        </script>
    </body>
</html>
