<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="font-display font-bold text-lg text-text">Dompet</h1>
            @if (auth()->user()->hasVerifiedEmail())
                <a href="{{ route('wallets.create') }}"
                   class="min-h-[44px] px-4 py-2 inline-flex items-center gap-1.5 rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Dompet</span>
                </a>
            @endif
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-accent/35 border border-muted px-4 py-3 text-sm font-semibold text-text">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($wallets->isEmpty())
        <div class="bg-surface/85 rounded-xl border border-muted p-8 text-center">
            <p class="text-sm text-text/75">Belum ada dompet. Buat dompet pertama untuk mulai mencatat keuangan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach ($wallets as $wallet)
                @php
                    $balance = $wallet->computed_balance;
                    $hasTx = ($wallet->transactions_count + $wallet->incoming_transfers_count) > 0;
                    $typeLabel = match ($wallet->type) {
                        'cash' => 'Tunai',
                        'bank' => 'Bank',
                        'ewallet' => 'E-Wallet',
                        default => $wallet->type,
                    };
                @endphp
                <div x-data="{ adjusting: false }"
                     class="bg-surface/85 rounded-xl border border-muted p-4 {{ $wallet->archived_at ? 'opacity-65' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-3.5 h-3.5 rounded-full shrink-0 border border-muted" style="background-color: {{ $wallet->color }}"></span>
                            <div class="min-w-0">
                                <h2 class="font-display font-bold text-base text-text truncate">{{ $wallet->name }}</h2>
                                <span class="text-xs text-text/70">
                                    {{ $typeLabel }}
                                    @if ($wallet->archived_at)
                                        · Diarsipkan
                                    @endif
                                </span>
                            </div>
                        </div>
                        <p class="font-display font-bold text-base tabular-nums whitespace-nowrap {{ $balance < 0 ? 'text-text underline decoration-[#7D66B8]' : 'text-text' }}">
                            {{ \App\Support\MoneyFormatter::rupiah($balance) }}
                        </p>
                    </div>

                    @if (auth()->user()->hasVerifiedEmail())
                        <div class="mt-4 pt-3 border-t border-muted/50 flex flex-wrap items-center gap-2">
                            <button type="button" @click="adjusting = !adjusting"
                                    class="min-h-[40px] px-3 py-1.5 rounded-lg border border-muted bg-bg/50 text-xs font-semibold text-text hover:bg-accent-soft/70 transition-colors">
                                Sesuaikan Saldo
                            </button>
                            <a href="{{ route('wallets.edit', $wallet) }}"
                               class="min-h-[40px] px-3 py-1.5 inline-flex items-center rounded-lg border border-muted bg-bg/50 text-xs font-semibold text-text hover:bg-accent-soft/70 transition-colors">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('wallets.archive', $wallet) }}">
                                @csrf
                                <button type="submit"
                                        class="min-h-[40px] px-3 py-1.5 rounded-lg border border-muted bg-bg/50 text-xs font-semibold text-text hover:bg-accent-soft/70 transition-colors">
                                    {{ $wallet->archived_at ? 'Aktifkan' : 'Arsipkan' }}
                                </button>
                            </form>
                            @if (! $hasTx)
                                <form method="POST" action="{{ route('wallets.destroy', $wallet) }}"
                                      onsubmit="return confirm('Hapus dompet ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="min-h-[40px] px-3 py-1.5 rounded-lg text-xs font-semibold text-text/80 hover:text-text hover:bg-accent/40 transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>

                        <form x-show="adjusting" x-cloak method="POST" action="{{ route('wallets.adjust', $wallet) }}"
                              class="mt-3 pt-3 border-t border-muted/50 flex flex-col sm:flex-row gap-2">
                            @csrf
                            <input type="number" name="actual_balance" inputmode="numeric" required
                                   value="{{ $balance }}"
                                   placeholder="Saldo asli (Rp)"
                                   class="flex-1 min-h-[44px] rounded-lg border-muted bg-bg/50 text-text placeholder:text-text/45 focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm tabular-nums">
                            <button type="submit"
                                    class="min-h-[44px] px-4 py-2 rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
                                Simpan
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
