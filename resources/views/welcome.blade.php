<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#F9DAD0">

        <title>{{ config('app.name', 'DompetKu') }} — Catatan Keuangan Harian</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-bg text-text min-h-screen selection:bg-accent selection:text-text">
        <!-- Floating Glass Navbar -->
        <header class="fixed top-3 inset-x-4 lg:inset-x-8 z-40">
            <div class="max-w-6xl mx-auto glass-nav rounded-xl px-4 sm:px-6 h-14 flex items-center justify-between">
                <a href="/" class="flex items-center gap-2.5 font-display font-bold text-lg tracking-tight text-text">
                    <x-application-logo class="w-6 h-6 text-text" />
                    <span>{{ config('app.name', 'DompetKu') }}</span>
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="min-h-[38px] px-4 py-1.5 inline-flex items-center rounded-full bg-accent hover:brightness-95 text-sm font-semibold text-text border border-muted transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="min-h-[38px] px-3.5 py-1.5 inline-flex items-center rounded-full text-sm font-medium text-text/85 hover:text-text hover:bg-surface transition-colors">
                                Masuk
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="min-h-[38px] px-4 py-1.5 inline-flex items-center rounded-full bg-accent hover:brightness-95 text-sm font-semibold text-text border border-muted transition">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <!-- Asymmetric Hero & Ledger Preview -->
        <main class="max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <!-- Left Column: Copy & CTA -->
                <div class="lg:col-span-7 space-y-6 pt-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent-soft border border-muted text-xs font-semibold text-text">
                        <span class="w-1.5 h-1.5 rounded-full bg-text"></span>
                        <span>Pencatatan keuangan pribadi</span>
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl font-bold tracking-tight text-text leading-[1.12]">
                        Catat arus kas harian tanpa spreadsheet yang berantakan.
                    </h1>

                    <p class="text-base sm:text-lg text-text/80 max-w-xl leading-relaxed">
                        Pantau saldo tunai, rekening bank, dan e-wallet dalam satu tempat. Atur batas budget per kategori dan lihat sisa dana bulan ini secara langsung.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="min-h-[44px] px-5 py-2.5 inline-flex items-center gap-2 rounded-lg bg-accent hover:brightness-95 text-sm font-semibold text-text border border-muted transition">
                                <span>Buka Dashboard</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="min-h-[44px] px-5 py-2.5 inline-flex items-center gap-2 rounded-lg bg-accent hover:brightness-95 text-sm font-semibold text-text border border-muted transition">
                                    <span>Mulai Catat Sekarang</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            @endif
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="min-h-[44px] px-5 py-2.5 inline-flex items-center rounded-lg bg-surface hover:bg-accent-soft/70 text-sm font-semibold text-text border border-muted transition-colors">
                                    Sudah Punya Akun
                                </a>
                            @endif
                        @endauth
                    </div>

                    <!-- Compact Capabilities List -->
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6 border-t border-muted/60">
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-surface border border-muted flex items-center justify-center shrink-0 text-text">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 0 0-2.25-2.25H15a3 3 0 1 1-6 0H5.25A2.25 2.25 0 0 0 3 12m18 0v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 9m18 0V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v3" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-sm font-semibold text-text">Multi-dompet &amp; transfer</dt>
                                <dd class="text-xs text-text/75 mt-0.5">Pisahkan saldo tunai, rekening, dan e-wallet dengan mutasi antar-dompet.</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-lg bg-accent-soft border border-muted flex items-center justify-center shrink-0 text-text">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-sm font-semibold text-text">Batas budget bulanan</dt>
                                <dd class="text-xs text-text/75 mt-0.5">Lihat persentase pemakaian per kategori sebelum pengeluaran melewati batas.</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <!-- Right Column: Structured Ledger Preview -->
                <div class="lg:col-span-5">
                    <div class="bg-surface/90 border border-muted rounded-xl p-5 space-y-4">
                        <div class="flex items-center justify-between border-b border-muted/60 pb-3">
                            <div>
                                <p class="text-xs uppercase tracking-wider font-semibold text-text/70">Ringkasan Contoh</p>
                                <p class="font-display text-2xl font-bold tabular-nums text-text mt-0.5">Rp 8.450.000</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-md bg-accent-soft border border-muted text-xs font-semibold text-text">
                                3 Dompet
                            </span>
                        </div>

                        <div class="space-y-2.5">
                            <div class="p-3 rounded-lg bg-bg/60 border border-muted/70 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-text">Makan &amp; Minum</p>
                                    <p class="text-xs text-text/70">BCA · Hari ini</p>
                                </div>
                                <span class="text-sm font-bold tabular-nums text-text">-Rp 48.000</span>
                            </div>

                            <div class="p-3 rounded-lg bg-accent-soft/70 border border-muted/70 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-text">Gaji Bulanan</p>
                                    <p class="text-xs text-text/70">Mandiri · 1 Des</p>
                                </div>
                                <span class="text-sm font-bold tabular-nums text-text">+Rp 9.500.000</span>
                            </div>

                            <div class="p-3 rounded-lg bg-bg/60 border border-muted/70 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-text">Budget Transportasi</span>
                                    <span class="font-bold tabular-nums text-text">68%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-surface border border-muted/50 overflow-hidden">
                                    <div class="h-full bg-accent rounded-full" style="width: 68%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
