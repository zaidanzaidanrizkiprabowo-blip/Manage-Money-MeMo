<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Edit Transaksi</h1>
    </x-slot>

    <div class="max-w-xl bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-6">
        <form method="POST" action="{{ route('transactions.update', $transaction) }}">
            @csrf
            @method('PUT')
            @include('transactions._form', ['transaction' => $transaction])
        </form>
    </div>
</x-app-layout>
