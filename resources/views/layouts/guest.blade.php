<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#F9DAD0">
        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="apple-touch-icon" href="/icons/icon-192.png">

        <title>{{ config('app.name', 'DompetKu') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans bg-bg text-text antialiased selection:bg-accent selection:text-text">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8">
            <div class="mb-6">
                <a href="/" class="inline-flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] rounded-lg p-1">
                    <x-application-logo class="w-10 h-10 text-text" />
                    <span class="font-display text-xl font-bold tracking-tight text-text">{{ config('app.name', 'DompetKu') }}</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-surface/85 border border-muted rounded-xl shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
