<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display font-bold text-lg text-text">Edit Transaksi</h1>
    </x-slot>

    <div class="max-w-xl bg-surface/85 rounded-xl border border-muted p-4 sm:p-6">
        <form method="POST" action="{{ route('transactions.update', $transaction) }}">
            @csrf
            @method('PUT')
            @include('transactions._form', ['transaction' => $transaction])
        </form>
    </div>
</x-app-layout>
