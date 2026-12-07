<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display font-bold text-lg text-text">Tambah Kategori</h1>
    </x-slot>

    <div class="max-w-lg bg-surface/85 rounded-xl border border-muted p-4 sm:p-6">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            @include('categories._form')
        </form>
    </div>
</x-app-layout>
