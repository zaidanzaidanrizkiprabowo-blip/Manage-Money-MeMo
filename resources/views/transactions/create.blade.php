<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Catat Transaksi</h1>
    </x-slot>

    @if ($wallets->isEmpty())
        <div class="max-w-lg bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6">
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Anda belum memiliki dompet aktif. Buat dompet terlebih dahulu sebelum mencatat transaksi.</p>
            <a href="{{ route('wallets.create') }}"
               class="min-h-[44px] px-4 py-2 inline-flex items-center rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
                + Tambah Dompet
            </a>
        </div>
    @else
        <div class="max-w-xl bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
            <form method="POST" action="{{ route('transactions.store') }}">
                @csrf
                @include('transactions._form')
            </form>
        </div>
    @endif
</x-app-layout>
