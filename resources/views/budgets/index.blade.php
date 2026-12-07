<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-semibold text-lg text-gray-900 dark:text-gray-100">
                Budget · {{ \App\Support\MoneyFormatter::bulanTahun($date) }}
            </h1>

            <form method="GET" action="{{ route('budgets.index') }}" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                       aria-label="Pilih Bulan"
                       class="min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
            </form>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    @if (auth()->user()->hasVerifiedEmail())
        <div class="mb-4 flex justify-end">
            <form method="POST" action="{{ route('budgets.copy-previous') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <button type="submit"
                        class="min-h-[44px] px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
                    Salin dari bulan lalu
                </button>
            </form>
        </div>
    @endif

    <form method="POST" action="{{ route('budgets.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="month" value="{{ $month }}">

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            @foreach ($categories as $category)
                @php
                    $budgetAmount = $budgets->get($category->id)?->amount ?? 0;
                    $spent = (int) ($spentByCategory->get($category->id) ?? 0);
                    $pct = $budgetAmount > 0 ? (int) round(($spent / $budgetAmount) * 100) : 0;
                    $barColor = $pct >= 100 ? 'bg-rose-600' : ($pct >= 80 ? 'bg-amber-500' : 'bg-teal-600');
                @endphp
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-teal-600 dark:text-teal-400 shrink-0">
                                <x-category-icon :name="$category->icon" class="w-4 h-4" />
                            </span>
                            <span class="font-medium text-sm text-gray-900 dark:text-gray-100 truncate">{{ $category->name }}</span>
                        </div>
                        @if ($budgetAmount > 0)
                            <span class="text-xs font-semibold {{ $pct >= 100 ? 'text-rose-600 dark:text-rose-400' : ($pct >= 80 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-600 dark:text-gray-400') }}">
                                {{ $pct }}%
                            </span>
                        @endif
                    </div>

                    @if ($budgetAmount > 0)
                        <div>
                            <div class="w-full h-2 rounded-full bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                <div class="h-full {{ $barColor }}" style="width: {{ min($pct, 100) }}%"></div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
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
                               class="w-full min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
                    </div>
                </div>
            @endforeach
        </div>

        @if (auth()->user()->hasVerifiedEmail())
            <div class="pt-2">
                <button type="submit"
                        class="min-h-[44px] px-6 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
                    Simpan Budget
                </button>
            </div>
        @endif
    </form>
</x-app-layout>
