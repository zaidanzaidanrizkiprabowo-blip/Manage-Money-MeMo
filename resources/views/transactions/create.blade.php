<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display font-bold text-lg text-text">Catat Transaksi</h1>
    </x-slot>

    @if ($wallets->isEmpty())
        <div class="max-w-lg bg-surface/85 rounded-xl border border-muted p-6">
            <p class="text-sm text-text/80 mb-4">Anda belum memiliki dompet aktif. Buat dompet terlebih dahulu sebelum mencatat transaksi.</p>
            <a href="{{ route('wallets.create') }}"
               class="min-h-[44px] px-4 py-2 inline-flex items-center rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
                + Tambah Dompet
            </a>
        </div>
    @else
        <div class="max-w-xl bg-surface/85 rounded-xl border border-muted p-4 sm:p-6">
            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf
                @include('transactions._form')
            </form>
        </div>
    @endif
</x-app-layout>
