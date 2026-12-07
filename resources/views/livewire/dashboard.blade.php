<div x-data="{
        hidden: localStorage.getItem('hideAmounts') === '1',
        toggleHidden() {
            this.hidden = !this.hidden;
            localStorage.setItem('hideAmounts', this.hidden ? '1' : '0');
        }
     }"
     x-init="$nextTick(() => window.renderDashboardCharts(@js($donutChart), @js($barChart)))"
     class="space-y-4">

    <!-- Header: Pemilih Bulan & Tombol Mata -->
    <div class="flex items-center justify-between gap-2 bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 px-3 py-2">
        <div class="flex items-center gap-1">
            <button type="button" wire:click="previousMonth" aria-label="Bulan sebelumnya"
                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-lg font-semibold">
                ‹
            </button>
            <span class="font-semibold text-sm sm:text-base px-2 text-gray-900 dark:text-gray-100">
                {{ \App\Support\MoneyFormatter::bulanTahun($currentDate) }}
            </span>
            <button type="button" wire:click="nextMonth" aria-label="Bulan berikutnya"
                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-lg font-semibold">
                ›
            </button>
        </div>

        <button type="button" @click="toggleHidden()" aria-label="Sembunyikan atau tampilkan nominal"
                class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-600 dark:text-gray-300">
            <svg x-show="!hidden" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
            </svg>
            <svg x-show="hidden" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
            </svg>
        </button>
    </div>

    <!-- Empty state 3 langkah -->
    @if (! $hasWallets || ($recentTransactions->isEmpty() && $budgetItems->isEmpty()))
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-teal-200 dark:border-teal-800 p-4 sm:p-5">
            <h2 class="font-semibold text-sm sm:text-base text-gray-900 dark:text-gray-100 mb-3">Mulai dalam 3 langkah</h2>
            <ol class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                <li class="p-3 rounded-lg border {{ $hasWallets ? 'border-emerald-200 bg-emerald-50/50 dark:border-emerald-800 dark:bg-emerald-950/30' : 'border-gray-200 dark:border-gray-800' }}">
                    <a href="{{ route('wallets.index') }}" class="font-medium text-teal-700 dark:text-teal-400">
                        1. Buat dompet {{ $hasWallets ? '✓' : '→' }}
                    </a>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Tambahkan tunai, bank, atau e-wallet.</p>
                </li>
                <li class="p-3 rounded-lg border {{ $recentTransactions->isNotEmpty() ? 'border-emerald-200 bg-emerald-50/50 dark:border-emerald-800 dark:bg-emerald-950/30' : 'border-gray-200 dark:border-gray-800' }}">
                    <a href="{{ route('transactions.index') }}" class="font-medium text-teal-700 dark:text-teal-400">
                        2. Catat transaksi {{ $recentTransactions->isNotEmpty() ? '✓' : '→' }}
                    </a>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Input pemasukan atau pengeluaran pertama.</p>
                </li>
                <li class="p-3 rounded-lg border {{ $budgetItems->isNotEmpty() ? 'border-emerald-200 bg-emerald-50/50 dark:border-emerald-800 dark:bg-emerald-950/30' : 'border-gray-200 dark:border-gray-800' }}">
                    <a href="{{ route('budgets.index', ['month' => $monthKey]) }}" class="font-medium text-teal-700 dark:text-teal-400">
                        3. Set budget {{ $budgetItems->isNotEmpty() ? '✓' : '→' }}
                    </a>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Atur batas pengeluaran per kategori.</p>
                </li>
            </ol>
        </div>
    @endif

    <!-- Widget 1 & 2 -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <!-- 1. Total saldo semua dompet -->
        <div class="bg-teal-700 dark:bg-teal-900 text-white rounded-xl p-4 sm:p-5">
            <p class="text-xs uppercase tracking-wide text-teal-100">Total Saldo Semua Dompet</p>
            <p class="mt-2 text-2xl font-bold">
                <span x-show="!hidden">{{ \App\Support\MoneyFormatter::rupiah($totalBalance) }}</span>
                <span x-show="hidden" x-cloak>Rp •••••</span>
            </p>
            <a href="{{ route('wallets.index') }}" class="inline-block mt-2 text-xs text-teal-100 underline">
                Kelola dompet
            </a>
        </div>

        <!-- 2. Pemasukan, pengeluaran, selisih bulan ini -->
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-5 md:col-span-1 xl:col-span-2">
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400 mb-3">
                Ringkasan Bulan Ini
            </p>
            <div class="grid grid-cols-3 gap-2 sm:gap-4">
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Pemasukan</p>
                    <p class="mt-1 font-bold text-sm sm:text-base text-emerald-600 dark:text-emerald-400">
                        <span x-show="!hidden">{{ \App\Support\MoneyFormatter::shortRupiah($monthlyIncome) }}</span>
                        <span x-show="hidden" x-cloak>Rp •••••</span>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Pengeluaran</p>
                    <p class="mt-1 font-bold text-sm sm:text-base text-rose-600 dark:text-rose-400">
                        <span x-show="!hidden">{{ \App\Support\MoneyFormatter::shortRupiah($monthlyExpense) }}</span>
                        <span x-show="hidden" x-cloak>Rp •••••</span>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Selisih</p>
                    <p class="mt-1 font-bold text-sm sm:text-base {{ $monthlyDiff >= 0 ? 'text-gray-900 dark:text-gray-100' : 'text-rose-600 dark:text-rose-400' }}">
                        <span x-show="!hidden">{{ \App\Support\MoneyFormatter::shortRupiah($monthlyDiff) }}</span>
                        <span x-show="hidden" x-cloak>Rp •••••</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget 3: Budget per kategori -->
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-sm sm:text-base text-gray-900 dark:text-gray-100">Budget Bulan Ini</h2>
            <a href="{{ route('budgets.index', ['month' => $monthKey]) }}" class="text-xs font-medium text-teal-600 dark:text-teal-400">
                Atur budget
            </a>
        </div>

        @if ($budgetItems->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada budget untuk bulan ini.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach ($budgetItems as $item)
                    @php
                        $pct = $item['pct'];
                        $barColor = $pct >= 100 ? 'bg-rose-600' : ($pct >= 80 ? 'bg-amber-500' : 'bg-teal-600');
                        $pctColor = $pct >= 100 ? 'text-rose-600 dark:text-rose-400' : ($pct >= 80 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-700 dark:text-gray-300');
                    @endphp
                    <div class="p-3 rounded-lg border border-gray-100 dark:border-gray-800">
                        <div class="flex items-center justify-between text-sm mb-1.5">
                            <span class="font-medium text-gray-900 dark:text-gray-100 truncate">{{ $item['name'] }}</span>
                            <span class="font-bold {{ $pctColor }}">{{ $pct }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-gray-100 dark:bg-gray-800 overflow-hidden">
                            <div class="h-full {{ $barColor }}" style="width: {{ min($pct, 100) }}%"></div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                            <span x-show="!hidden">{{ \App\Support\MoneyFormatter::rupiah($item['spent']) }} / {{ \App\Support\MoneyFormatter::rupiah($item['amount']) }}</span>
                            <span x-show="hidden" x-cloak>Rp ••••• / Rp •••••</span>
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Widget 4 & 5: Charts -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-5">
            <h2 class="font-semibold text-sm sm:text-base text-gray-900 dark:text-gray-100 mb-3">Pengeluaran per Kategori</h2>
            <div class="h-64" wire:ignore>
                <canvas id="expenseDonutChart"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-5">
            <h2 class="font-semibold text-sm sm:text-base text-gray-900 dark:text-gray-100 mb-3">6 Bulan Terakhir</h2>
            <div class="h-64" wire:ignore>
                <canvas id="sixMonthBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Widget 6: 5 Transaksi Terakhir -->
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 sm:p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-sm sm:text-base text-gray-900 dark:text-gray-100">Transaksi Terakhir</h2>
            <a href="{{ route('transactions.index') }}" class="text-xs font-medium text-teal-600 dark:text-teal-400">
                Lihat semua
            </a>
        </div>

        @if ($recentTransactions->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada transaksi tercatat.</p>
        @else
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach ($recentTransactions as $tx)
                    <div class="py-2.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-9 h-9 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center shrink-0
                                {{ $tx->type === 'income' ? 'text-emerald-600' : ($tx->type === 'transfer' ? 'text-blue-600' : 'text-rose-600') }}">
                                @if ($tx->type === 'transfer')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                                    </svg>
                                @else
                                    <x-category-icon :name="$tx->category_icon ?? 'ellipsis'" class="w-4 h-4" />
                                @endif
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">
                                    {{ $tx->type === 'transfer' ? "Transfer: {$tx->wallet_name} → {$tx->to_wallet_name}" : ($tx->category_name ?? 'Tanpa Kategori') }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                    {{ \App\Support\MoneyFormatter::tanggal(\Carbon\Carbon::parse($tx->date)) }} · {{ $tx->wallet_name }}
                                </p>
                            </div>
                        </div>

                        <span class="font-semibold text-sm whitespace-nowrap
                            {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : ($tx->type === 'transfer' ? 'text-gray-700 dark:text-gray-300' : 'text-rose-600 dark:text-rose-400') }}">
                            <span x-show="!hidden">{{ $tx->type === 'income' ? '+' : ($tx->type === 'expense' ? '-' : '') }}{{ \App\Support\MoneyFormatter::rupiah($tx->amount) }}</span>
                            <span x-show="hidden" x-cloak>Rp •••••</span>
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
