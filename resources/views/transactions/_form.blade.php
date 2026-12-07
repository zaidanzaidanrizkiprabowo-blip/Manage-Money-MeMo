@php
    $initialType = old('type', $transaction->type ?? $defaultType ?? 'expense');
    $initialCat = old('category_id', $transaction->category_id ?? '');
@endphp

<div x-data="{
        type: '{{ $initialType }}',
        categoryId: '{{ $initialCat }}',
        scanning: false,
        scanError: '',
        async scanReceipt(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.scanning = true;
            this.scanError = '';
            const formData = new FormData();
            formData.append('image', file);

            try {
                const res = await fetch('{{ route('receipts.scan') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });
                const data = await res.json();
                if (!res.ok) {
                    this.scanError = data.message || 'Struk tidak terbaca, isi manual';
                    return;
                }
                this.$refs.amountInput.value = data.total ?? '';
                if (data.type === 'expense' || data.type === 'income') {
                    this.type = data.type;
                }
                this.categoryId = data.category_id ? String(data.category_id) : '';
                if (data.date) {
                    this.$refs.dateInput.value = data.date;
                }
                if (data.merchant) {
                    this.$refs.noteInput.value = data.merchant;
                }
            } catch {
                this.scanError = 'Struk tidak terbaca, isi manual';
            } finally {
                this.scanning = false;
                event.target.value = '';
            }
        }
     }" class="space-y-4">

    @if (! isset($transaction))
        <div class="flex flex-col gap-2">
            <label class="min-h-[44px] px-4 py-2 inline-flex items-center justify-center gap-2 rounded-xl border border-dashed border-muted text-text bg-accent-soft/60 text-sm font-semibold cursor-pointer hover:bg-accent-soft transition-colors">
                <svg class="w-5 h-5 text-text" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z"/>
                </svg>
                <span x-text="scanning ? 'Membaca struk...' : 'Scan Struk (Kamera)'"></span>
                <input type="file" accept="image/*" capture="environment" class="sr-only" @change="scanReceipt($event)" :disabled="scanning">
            </label>
            <p x-show="scanError" x-cloak x-text="scanError" class="text-xs font-semibold text-text bg-accent/35 border border-muted rounded-md px-2.5 py-1.5"></p>
        </div>
    @endif

    <!-- 1. Nominal paling atas -->
    <div>
        <label for="amount" class="block text-sm font-semibold text-text mb-1">Nominal (Rp)</label>
        <input id="amount" x-ref="amountInput" name="amount" type="number" inputmode="numeric" min="1" required autofocus
               value="{{ old('amount', $transaction->amount ?? '') }}"
               placeholder="0"
               class="w-full min-h-[52px] rounded-xl border-muted bg-bg/50 text-text placeholder:text-text/45 focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 font-display text-2xl font-bold tabular-nums">
        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
    </div>

    <!-- 2. Tipe = 3 toggle -->
    <div>
        <span class="block text-sm font-semibold text-text mb-1.5">Tipe</span>
        <input type="hidden" name="type" :value="type">
        <div class="grid grid-cols-3 gap-2">
            <button type="button" @click="type = 'expense'; categoryId = ''"
                    :class="type === 'expense' ? 'bg-accent text-text border-text/70' : 'bg-bg/50 text-text/80 border-muted hover:bg-accent-soft/60'"
                    class="min-h-[44px] rounded-lg border text-sm font-semibold transition-colors">
                Pengeluaran
            </button>
            <button type="button" @click="type = 'income'; categoryId = ''"
                    :class="type === 'income' ? 'bg-accent text-text border-text/70' : 'bg-bg/50 text-text/80 border-muted hover:bg-accent-soft/60'"
                    class="min-h-[44px] rounded-lg border text-sm font-semibold transition-colors">
                Pemasukan
            </button>
            <button type="button" @click="type = 'transfer'; categoryId = ''"
                    :class="type === 'transfer' ? 'bg-accent text-text border-text/70' : 'bg-bg/50 text-text/80 border-muted hover:bg-accent-soft/60'"
                    class="min-h-[44px] rounded-lg border text-sm font-semibold transition-colors">
                Transfer
            </button>
        </div>
        <x-input-error :messages="$errors->get('type')" class="mt-1" />
    </div>

    <!-- 3. Dompet -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="wallet_id" class="block text-sm font-semibold text-text mb-1"
                   x-text="type === 'transfer' ? 'Dari Dompet' : 'Dompet'">Dompet</label>
            <select id="wallet_id" name="wallet_id" required
                    class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
                <option value="">Pilih Dompet</option>
                @foreach ($wallets as $wallet)
                    <option value="{{ $wallet->id }}" @selected((string) old('wallet_id', $transaction->wallet_id ?? '') === (string) $wallet->id)>
                        {{ $wallet->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('wallet_id')" class="mt-1" />
        </div>

        <div x-show="type === 'transfer'" x-cloak>
            <label for="to_wallet_id" class="block text-sm font-semibold text-text mb-1">Ke Dompet</label>
            <select id="to_wallet_id" name="to_wallet_id" :required="type === 'transfer'"
                    class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
                <option value="">Pilih Dompet Tujuan</option>
                @foreach ($wallets as $wallet)
                    <option value="{{ $wallet->id }}" @selected((string) old('to_wallet_id', $transaction->to_wallet_id ?? '') === (string) $wallet->id)>
                        {{ $wallet->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('to_wallet_id')" class="mt-1" />
        </div>
    </div>

    <!-- 4. Kategori = grid ikon (disembunyikan saat transfer) -->
    <div x-show="type !== 'transfer'" x-cloak>
        <span class="block text-sm font-semibold text-text mb-2">Kategori</span>
        <input type="hidden" name="category_id" :value="categoryId">
        <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
            @foreach ($categories as $cat)
                <button type="button"
                        x-show="type === '{{ $cat->type }}'"
                        @click="categoryId = '{{ $cat->id }}'"
                        :class="categoryId === '{{ $cat->id }}'
                            ? 'border-text/75 bg-accent text-text'
                            : 'border-muted bg-bg/50 text-text/80 hover:bg-accent-soft/60 hover:text-text'"
                        class="min-h-[56px] p-2 rounded-xl border flex flex-col items-center justify-center gap-1 text-center transition-colors">
                    <x-category-icon :name="$cat->icon" class="w-5 h-5" />
                    <span class="text-xs font-semibold leading-tight truncate max-w-full">{{ $cat->name }}</span>
                </button>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
    </div>

    <!-- 5. Tanggal & Catatan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="date" class="block text-sm font-semibold text-text mb-1">Tanggal</label>
            <input id="date" x-ref="dateInput" name="date" type="date" required
                   value="{{ old('date', isset($transaction) ? $transaction->date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                   class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
            <x-input-error :messages="$errors->get('date')" class="mt-1" />
        </div>

        <div>
            <label for="note" class="block text-sm font-semibold text-text mb-1">Catatan (opsional)</label>
            <input id="note" x-ref="noteInput" name="note" type="text" maxlength="255"
                   value="{{ old('note', $transaction->note ?? '') }}"
                   placeholder="Maks 255 karakter"
                   class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text placeholder:text-text/45 focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
            <x-input-error :messages="$errors->get('note')" class="mt-1" />
        </div>
    </div>

    <div class="pt-2 flex items-center gap-3">
        <button type="submit"
                class="min-h-[44px] px-5 py-2.5 rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
            Simpan
        </button>
        <a href="{{ route('transactions.index') }}"
           class="min-h-[44px] px-4 py-2.5 inline-flex items-center rounded-lg border border-muted bg-bg/50 text-sm font-semibold text-text hover:bg-accent-soft/60 transition-colors">
            Batal
        </a>
    </div>
</div>
