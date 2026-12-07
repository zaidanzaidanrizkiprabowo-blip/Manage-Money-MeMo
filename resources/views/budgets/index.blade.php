<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-display font-bold text-lg text-text">
                Budget · {{ \App\Support\MoneyFormatter::bulanTahun($date) }}
            </h1>

            <form method="GET" action="{{ route('budgets.index') }}" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                       aria-label="Pilih Bulan"
                       class="min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
            </form>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-accent/35 border border-muted px-4 py-3 text-sm font-semibold text-text">
            {{ $errors->first() }}
        </div>
    @endif

    @if (auth()->user()->hasVerifiedEmail())
        <div class="mb-4 flex justify-end">
            <form method="POST" action="{{ route('budgets.copy-previous') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <button type="submit"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-muted bg-surface text-sm font-semibold text-text hover:bg-accent-soft/70 transition-colors">
                    Salin dari bulan lalu
                </button>
            </form>
        </div>
    @endif

    <form method="POST" action="{{ route('budgets.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="month" value="{{ $month }}">

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            @foreach ($categories as $category)
                @php
                    $budgetAmount = $budgets->get($category->id)?->amount ?? 0;
                    $spent = (int) ($spentByCategory->get($category->id) ?? 0);
                    $pct = $budgetAmount > 0 ? (int) round(($spent / $budgetAmount) * 100) : 0;
                    $barColor = $pct >= 100 ? 'bg-text/85' : ($pct >= 80 ? 'bg-accent' : 'bg-accent-soft');
                    $cardBorder = $pct >= 100 ? 'border-text/70' : 'border-muted';
                @endphp
                <div class="bg-surface/85 rounded-xl border {{ $cardBorder }} p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-9 h-9 rounded-lg bg-bg/60 border border-muted flex items-center justify-center text-text shrink-0">
                                <x-category-icon :name="$category->icon" class="w-4 h-4" />
                            </span>
                            <span class="font-semibold text-sm text-text truncate">{{ $category->name }}</span>
                        </div>
                        @if ($budgetAmount > 0)
                            <span class="font-display text-xs font-bold tabular-nums {{ $pct >= 100 ? 'text-text underline decoration-[#7D66B8]' : 'text-text' }}">
                                {{ $pct }}%
                            </span>
                        @endif
                    </div>

                    @if ($budgetAmount > 0)
                        <div>
                            <div class="w-full h-2.5 rounded-full bg-bg/60 border border-muted/50 overflow-hidden">
                                <div class="h-full {{ $barColor }} rounded-full" style="width: {{ min($pct, 100) }}%"></div>
                            </div>
                            <p class="mt-1.5 text-xs text-text/75 tabular-nums">
                                Terpakai {{ \App\Support\MoneyFormatter::rupiah($spent) }} dari {{ \App\Support\MoneyFormatter::rupiah($budgetAmount) }}
                            </p>
                        </div>
                    @endif

                    <div>
                        <label for="budget-{{ $category->id }}" class="sr-only">Budget {{ $category->name }}</label>
                        <input id="budget-{{ $category->id }}"
                               type="number"
                               inputmode="numeric"
                               min="0"
                               name="amounts[{{ $category->id }}]"
                               value="{{ old('amounts.' . $category->id, $budgetAmount > 0 ? $budgetAmount : '') }}"
                               placeholder="Nominal budget (Rp)"
                               @disabled(! auth()->user()->hasVerifiedEmail())
                               class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text placeholder:text-text/45 focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm tabular-nums disabled:opacity-50">
                    </div>
                </div>
            @endforeach
        </div>

        @if (auth()->user()->hasVerifiedEmail())
            <div class="pt-2">
                <button type="submit"
                        class="min-h-[44px] px-6 py-2.5 rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
                    Simpan Budget
                </button>
            </div>
        @endif
    </form>
</x-app-layout>
