<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Tambah Dompet</h1>
    </x-slot>

    <div class="max-w-lg bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
        <form method="POST" action="{{ route('wallets.store') }}">
            @csrf
            @include('wallets._form')
        </form>
    </div>
</x-app-layout>
