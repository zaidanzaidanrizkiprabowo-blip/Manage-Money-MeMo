<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Transaksi</h1>
            @if (auth()->user()->hasVerifiedEmail())
                <a href="{{ route('transactions.create') }}"
                   class="min-h-[44px] px-4 py-2 inline-flex items-center rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
                    + Catat
                </a>
            @endif
        </div>
    </x-slot>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('transactions.index') }}"
          class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-3 sm:p-4 mb-4 space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
            <input type="month" name="month" value="{{ $month }}" aria-label="Filter Bulan"
                   class="min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">

            <select name="wallet_id" aria-label="Filter Dompet"
                    class="min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
                <option value="">Semua Dompet</option>
                @foreach ($wallets as $w)
                    <option value="{{ $w->id }}" @selected((string) $walletId === (string) $w->id)>{{ $w->name }}</option>
                @endforeach
            </select>

            <select name="category_id" aria-label="Filter Kategori"
                    class="min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) $categoryId === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>

            <select name="type" aria-label="Filter Tipe"
                    class="min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
                <option value="">Semua Tipe</option>
                <option value="expense" @selected($type === 'expense')>Pengeluaran</option>
                <option value="income" @selected($type === 'income')>Pemasukan</option>
                <option value="transfer" @selected($type === 'transfer')>Transfer</option>
            </select>

            <div class="flex gap-2">
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari catatan..."
                       class="w-full min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
                <button type="submit"
                        class="min-h-[44px] px-4 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium shrink-0">
                    Cari
                </button>
            </div>
        </div>
    </form>

    @if ($transactions->isEmpty())
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">Belum ada transaksi sesuai filter.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($grouped as $dateStr => $items)
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden">
                    <div class="px-4 py-2.5 bg-gray-50 dark:bg-gray-800/60 border-b border-gray-200 dark:border-gray-800 text-xs font-semibold text-gray-600 dark:text-gray-300">
                        {{ \App\Support\MoneyFormatter::tanggal(\Carbon\Carbon::parse($dateStr)) }}
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($items as $tx)
                            <div class="p-3 sm:px-4 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center shrink-0
                                        {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : ($tx->type === 'transfer' ? 'text-blue-600 dark:text-blue-400' : 'text-rose-600 dark:text-rose-400') }}">
                                        @if ($tx->type === 'transfer')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                                            </svg>
                                        @else
                                            <x-category-icon :name="$tx->category?->icon ?? 'ellipsis'" />
                                        @endif
                                    </span>

                                    <div class="min-w-0">
                                        <p class="font-medium text-sm text-gray-900 dark:text-gray-100 truncate">
                                            @if ($tx->type === 'transfer')
                                                Transfer: {{ $tx->wallet?->name }} → {{ $tx->toWallet?->name }}
                                            @else
                                                {{ $tx->category?->name ?? 'Tanpa Kategori' }}
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                            {{ $tx->wallet?->name }}
                                            @if ($tx->note)
                                                · {{ $tx->note }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="font-semibold text-sm whitespace-nowrap
                                        {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : ($tx->type === 'transfer' ? 'text-gray-700 dark:text-gray-300' : 'text-rose-600 dark:text-rose-400') }}">
                                        {{ $tx->type === 'income' ? '+' : ($tx->type === 'expense' ? '-' : '') }}{{ \App\Support\MoneyFormatter::rupiah($tx->amount) }}
                                    </span>

                                    @if (auth()->user()->hasVerifiedEmail())
                                        <a href="{{ route('transactions.edit', $tx) }}"
                                           aria-label="Edit transaksi"
                                           class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('transactions.destroy', $tx) }}"
                                              onsubmit="return confirm('Hapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus transaksi"
                                                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/40">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    @endif
</x-app-layout>
