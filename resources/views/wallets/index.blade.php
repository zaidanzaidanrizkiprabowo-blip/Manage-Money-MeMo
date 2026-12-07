<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h1 class="font-semibold text-lg text-gray-900 dark:text-gray-100">Dompet</h1>
            @if (auth()->user()->hasVerifiedEmail())
                <a href="{{ route('wallets.create') }}"
                   class="min-h-[44px] px-4 py-2 inline-flex items-center rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
                    + Tambah Dompet
                </a>
            @endif
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-800 px-4 py-3 text-sm text-red-700 dark:text-red-300">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($wallets->isEmpty())
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-6 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">Belum ada dompet. Buat dompet pertama untuk mulai mencatat keuangan.</p>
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
                     class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 p-4 {{ $wallet->archived_at ? 'opacity-60' : '' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: {{ $wallet->color }}"></span>
                            <div class="min-w-0">
                                <h2 class="font-semibold text-base text-gray-900 dark:text-gray-100 truncate">{{ $wallet->name }}</h2>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $typeLabel }}
                                    @if ($wallet->archived_at)
                                        · Diarsipkan
                                    @endif
                                </span>
                            </div>
                        </div>
                        <p class="font-bold text-base {{ $balance < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-gray-100' }} whitespace-nowrap">
                            {{ \App\Support\MoneyFormatter::rupiah($balance) }}
                        </p>
                    </div>

                    @if (auth()->user()->hasVerifiedEmail())
                        <div class="mt-4 pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center gap-2">
                            <button type="button" @click="adjusting = !adjusting"
                                    class="min-h-[44px] px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
                                Sesuaikan Saldo
                            </button>
                            <a href="{{ route('wallets.edit', $wallet) }}"
                               class="min-h-[44px] px-3 py-1.5 inline-flex items-center rounded-lg border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('wallets.archive', $wallet) }}">
                                @csrf
                                <button type="submit"
                                        class="min-h-[44px] px-3 py-1.5 rounded-lg border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">
                                    {{ $wallet->archived_at ? 'Aktifkan' : 'Arsipkan' }}
                                </button>
                            </form>
                            @if (! $hasTx)
                                <form method="POST" action="{{ route('wallets.destroy', $wallet) }}"
                                      onsubmit="return confirm('Hapus dompet ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="min-h-[44px] px-3 py-1.5 rounded-lg text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>

                        <form x-show="adjusting" x-cloak method="POST" action="{{ route('wallets.adjust', $wallet) }}"
                              class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-col sm:flex-row gap-2">
                            @csrf
                            <input type="number" name="actual_balance" inputmode="numeric" required
                                   value="{{ $balance }}"
                                   placeholder="Saldo asli (Rp)"
                                   class="flex-1 min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
                            <button type="submit"
                                    class="min-h-[44px] px-4 py-2 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
                                Simpan
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
