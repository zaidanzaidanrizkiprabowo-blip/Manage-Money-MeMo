<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Kategori</h1>
            @if (auth()->user()->hasVerifiedEmail())
                <a href="{{ route('categories.create') }}"
                   class="min-h-[44px] px-4 py-2 inline-flex items-center rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
                    + Tambah Kategori
                </a>
            @endif
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $typeKey => $typeLabel)
        <section class="mb-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-3">{{ $typeLabel }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach ($categories->where('type', $typeKey) as $category)
                    @php
                        $inUse = ($category->transactions_count + $category->budgets_count) > 0;
                    @endphp
                    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 flex items-center justify-between gap-3 {{ $category->archived_at ? 'opacity-60' : '' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-teal-600 dark:text-teal-400 shrink-0">
                                <x-category-icon :name="$category->icon" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-medium text-sm sm:text-base text-gray-900 dark:text-gray-100 truncate">{{ $category->name }}</p>
                                @if ($category->archived_at)
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Diarsipkan</span>
                                @endif
                            </div>
                        </div>

                        @if (auth()->user()->hasVerifiedEmail())
                            <div class="flex items-center gap-1 shrink-0">
                                <a href="{{ route('categories.edit', $category) }}"
                                   class="min-h-[44px] px-2.5 inline-flex items-center rounded-lg text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('categories.archive', $category) }}">
                                    @csrf
                                    <button type="submit"
                                            class="min-h-[44px] px-2.5 rounded-lg text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                                        {{ $category->archived_at ? 'Aktifkan' : 'Arsip' }}
                                    </button>
                                </form>
                                @if (! $inUse)
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                          onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="min-h-[44px] px-2.5 rounded-lg text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</x-app-layout>
