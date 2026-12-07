<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="font-display font-bold text-lg text-text">Kategori</h1>
            @if (auth()->user()->hasVerifiedEmail())
                <a href="{{ route('categories.create') }}"
                   class="min-h-[44px] px-4 py-2 inline-flex items-center gap-1.5 rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Kategori</span>
                </a>
            @endif
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-accent/35 border border-muted px-4 py-3 text-sm font-semibold text-text">
            {{ $errors->first() }}
        </div>
    @endif

    @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $typeKey => $typeLabel)
        <section class="mb-6">
            <h2 class="text-xs font-bold uppercase tracking-wider text-text/75 mb-3">{{ $typeLabel }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach ($categories->where('type', $typeKey) as $category)
                    @php
                        $inUse = ($category->transactions_count + $category->budgets_count) > 0;
                    @endphp
                    <div class="bg-surface/85 rounded-xl border border-muted p-4 flex items-center justify-between gap-3 {{ $category->archived_at ? 'opacity-65' : '' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-10 h-10 rounded-lg border border-muted flex items-center justify-center shrink-0 {{ $typeKey === 'income' ? 'bg-accent-soft text-text' : 'bg-bg/60 text-text' }}">
                                <x-category-icon :name="$category->icon" />
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-sm sm:text-base text-text truncate">{{ $category->name }}</p>
                                @if ($category->archived_at)
                                    <span class="text-xs text-text/70">Diarsipkan</span>
                                @endif
                            </div>
                        </div>

                        @if (auth()->user()->hasVerifiedEmail())
                            <div class="flex items-center gap-1 shrink-0">
                                <a href="{{ route('categories.edit', $category) }}"
                                   class="min-h-[40px] px-2.5 inline-flex items-center rounded-lg text-xs font-semibold text-text/85 hover:text-text hover:bg-accent/40 transition-colors">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('categories.archive', $category) }}">
                                    @csrf
                                    <button type="submit"
                                            class="min-h-[40px] px-2.5 rounded-lg text-xs font-semibold text-text/85 hover:text-text hover:bg-accent/40 transition-colors">
                                        {{ $category->archived_at ? 'Aktifkan' : 'Arsip' }}
                                    </button>
                                </form>
                                @if (! $inUse)
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                          onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="min-h-[40px] px-2.5 rounded-lg text-xs font-semibold text-text/80 hover:text-text hover:bg-accent/40 transition-colors">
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
