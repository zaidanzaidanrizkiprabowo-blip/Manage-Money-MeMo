<div x-data="{
        hidden: localStorage.getItem('hideAmounts') === '1',
        toggleHidden() {
            this.hidden = !this.hidden;
            localStorage.setItem('hideAmounts', this.hidden ? '1' : '0');
        }
     }"
     x-init="$nextTick(() => window.renderDashboardCharts(@js($donutChart), @js($barChart)))"
     class="space-y-5">

    <!-- Header: Pemilih Bulan & Tombol Mata -->
    <div class="flex items-center justify-between gap-2 bg-surface/85 rounded-xl border border-muted px-3 py-2">
        <div class="flex items-center gap-1">
            <button type="button" wire:click="previousMonth" aria-label="Bulan sebelumnya"
                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-text/80 hover:text-text hover:bg-accent/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>
            <span class="font-display font-bold text-sm sm:text-base px-2 text-text">
                {{ \App\Support\MoneyFormatter::bulanTahun($currentDate) }}
            </span>
            <button type="button" wire:click="nextMonth" aria-label="Bulan berikutnya"
                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-text/80 hover:text-text hover:bg-accent/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>
        </div>

        <button type="button" @click="toggleHidden()" aria-label="Sembunyikan atau tampilkan nominal"
                class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-text/80 hover:text-text hover:bg-accent/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] transition-colors">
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
        <div class="bg-surface/85 rounded-xl border border-muted p-4 sm:p-5">
            <h2 class="font-display font-bold text-sm sm:text-base text-text mb-3">Mulai dalam 3 langkah</h2>
            <ol class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">
                <li class="p-3.5 rounded-lg border {{ $hasWallets ? 'border-muted bg-accent-soft/80' : 'border-muted bg-bg/50' }}">
                    <a href="{{ route('wallets.index') }}" class="font-semibold text-text inline-flex items-center gap-1.5 hover:underline decoration-[#7D66B8]">
                        <span>1. Buat dompet</span>
                        @if ($hasWallets)
                            <svg class="w-4 h-4 text-text" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        @else
                            <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        @endif
                    </a>
                    <p class="text-xs text-text/75 mt-1">Tambahkan tunai, bank, atau e-wallet.</p>
                </li>
                <li class="p-3.5 rounded-lg border {{ $recentTransactions->isNotEmpty() ? 'border-muted bg-accent-soft/80' : 'border-muted bg-bg/50' }}">
                    <a href="{{ route('transactions.index') }}" class="font-semibold text-text inline-flex items-center gap-1.5 hover:underline decoration-[#7D66B8]">
                        <span>2. Catat transaksi</span>
                        @if ($recentTransactions->isNotEmpty())
                            <svg class="w-4 h-4 text-text" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        @else
                            <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        @endif
                    </a>
                    <p class="text-xs text-text/75 mt-1">Input pemasukan atau pengeluaran pertama.</p>
                </li>
                <li class="p-3.5 rounded-lg border {{ $budgetItems->isNotEmpty() ? 'border-muted bg-accent-soft/80' : 'border-muted bg-bg/50' }}">
                    <a href="{{ route('budgets.index', ['month' => $monthKey]) }}" class="font-semibold text-text inline-flex items-center gap-1.5 hover:underline decoration-[#7D66B8]">
                        <span>3. Set budget</span>
                        @if ($budgetItems->isNotEmpty())
                            <svg class="w-4 h-4 text-text" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        @else
                            <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        @endif
                    </a>
                    <p class="text-xs text-text/75 mt-1">Atur batas pengeluaran per kategori.</p>
                </li>
            </ol>
        </div>
    @endif

    <!-- Widget 1 & 2 (Asymmetric 1:2) -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        <!-- 1. Total saldo semua dompet -->
        <div class="bg-accent border border-muted text-text rounded-xl p-5 flex flex-col justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-text/80">Total Saldo Semua Dompet</p>
                <p class="mt-2 font-display text-2xl sm:text-3xl font-bold tabular-nums">
                    <span x-show="!hidden">{{ \App\Support\MoneyFormatter::rupiah($totalBalance) }}</span>
                    <span x-show="hidden" x-cloak>Rp •••••</span>
                </p>
            </div>
            <a href="{{ route('wallets.index') }}" class="inline-flex items-center gap-1 mt-4 text-xs font-semibold text-text underline decoration-text/50 hover:decoration-text">
                <span>Kelola dompet</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <!-- 2. Pemasukan, pengeluaran, selisih bulan ini -->
        <div class="bg-surface/85 rounded-xl border border-muted p-5 md:col-span-1 xl:col-span-2 flex flex-col justify-between">
            <p class="text-xs font-semibold uppercase tracking-wider text-text/75 mb-4">
                Ringkasan Bulan Ini
            </p>
            <div class="grid grid-cols-3 gap-3 sm:gap-5">
                <div class="p-3 rounded-lg bg-accent-soft/75 border border-muted">
                    <p class="text-xs font-medium text-text/80">Pemasukan</p>
                    <p class="mt-1 font-display font-bold text-sm sm:text-lg tabular-nums text-text">
                        <span x-show="!hidden">{{ \App\Support\MoneyFormatter::shortRupiah($monthlyIncome) }}</span>
                        <span x-show="hidden" x-cloak>Rp •••••</span>
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-bg/70 border border-muted">
                    <p class="text-xs font-medium text-text/80">Pengeluaran</p>
                    <p class="mt-1 font-display font-bold text-sm sm:text-lg tabular-nums text-text">
                        <span x-show="!hidden">{{ \App\Support\MoneyFormatter::shortRupiah($monthlyExpense) }}</span>
                        <span x-show="hidden" x-cloak>Rp •••••</span>
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-bg/70 border {{ $monthlyDiff >= 0 ? 'border-muted' : 'border-text/70' }}">
                    <p class="text-xs font-medium text-text/80">Selisih</p>
                    <p class="mt-1 font-display font-bold text-sm sm:text-lg tabular-nums {{ $monthlyDiff >= 0 ? 'text-text' : 'text-text underline decoration-[#7D66B8]' }}">
                        <span x-show="!hidden">{{ \App\Support\MoneyFormatter::shortRupiah($monthlyDiff) }}</span>
                        <span x-show="hidden" x-cloak>Rp •••••</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Widget 3: Budget per kategori -->
    <div class="bg-surface/85 rounded-xl border border-muted p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-display font-bold text-sm sm:text-base text-text">Budget Bulan Ini</h2>
            <a href="{{ route('budgets.index', ['month' => $monthKey]) }}" class="text-xs font-semibold text-text underline decoration-[#7D66B8] hover:text-text/80">
                Atur budget
            </a>
        </div>

        @if ($budgetItems->isEmpty())
            <p class="text-sm text-text/75">Belum ada budget untuk bulan ini.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
                @foreach ($budgetItems as $item)
                    @php
                        $pct = $item['pct'];
                        $barColor = $pct >= 100 ? 'bg-text/85' : ($pct >= 80 ? 'bg-accent' : 'bg-accent-soft');
                        $cardBorder = $pct >= 100 ? 'border-text/70' : 'border-muted';
                    @endphp
                    <div class="p-3.5 rounded-lg bg-bg/55 border {{ $cardBorder }}">
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="font-semibold text-text truncate">{{ $item['name'] }}</span>
                            <span class="font-display font-bold tabular-nums {{ $pct >= 100 ? 'text-text underline decoration-[#7D66B8]' : 'text-text' }}">{{ $pct }}%</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-surface border border-muted/50 overflow-hidden">
                            <div class="h-full {{ $barColor }} rounded-full" style="width: {{ min($pct, 100) }}%"></div>
                        </div>
                        <p class="mt-2 text-xs text-text/75 tabular-nums">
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
        <div class="bg-surface/85 rounded-xl border border-muted p-5">
            <h2 class="font-display font-bold text-sm sm:text-base text-text mb-3">Pengeluaran per Kategori</h2>
            <div class="h-64" wire:ignore>
                <canvas id="expenseDonutChart"></canvas>
            </div>
        </div>

        <div class="bg-surface/85 rounded-xl border border-muted p-5">
            <h2 class="font-display font-bold text-sm sm:text-base text-text mb-3">6 Bulan Terakhir</h2>
            <div class="h-64" wire:ignore>
                <canvas id="sixMonthBarChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Widget 6: 5 Transaksi Terakhir -->
    <div class="bg-surface/85 rounded-xl border border-muted p-5">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-display font-bold text-sm sm:text-base text-text">Transaksi Terakhir</h2>
            <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-text underline decoration-[#7D66B8] hover:text-text/80">
                Lihat semua
            </a>
        </div>

        @if ($recentTransactions->isEmpty())
            <p class="text-sm text-text/75">Belum ada transaksi tercatat.</p>
        @else
            <div class="divide-y divide-muted/50">
                @foreach ($recentTransactions as $tx)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-9 h-9 rounded-lg border border-muted flex items-center justify-center shrink-0 {{ $tx->type === 'income' ? 'bg-accent-soft text-text' : ($tx->type === 'transfer' ? 'bg-accent/50 text-text' : 'bg-bg text-text') }}">
                                @if ($tx->type === 'transfer')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                                    </svg>
                                @else
                                    <x-category-icon :name="$tx->category_icon ?? 'ellipsis'" class="w-4 h-4" />
                                @endif
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-text truncate">
                                    {{ $tx->type === 'transfer' ? "Transfer: {$tx->wallet_name} → {$tx->to_wallet_name}" : ($tx->category_name ?? 'Tanpa Kategori') }}
                                </p>
                                <p class="text-xs text-text/70 truncate">
                                    {{ \App\Support\MoneyFormatter::tanggal(\Carbon\Carbon::parse($tx->date)) }} · {{ $tx->wallet_name }}
                                </p>
                            </div>
                        </div>

                        <span class="font-display font-bold text-sm tabular-nums whitespace-nowrap text-text">
                            <span x-show="!hidden">{{ $tx->type === 'income' ? '+' : ($tx->type === 'expense' ? '-' : '') }}{{ \App\Support\MoneyFormatter::rupiah($tx->amount) }}</span>
                            <span x-show="hidden" x-cloak>Rp •••••</span>
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
