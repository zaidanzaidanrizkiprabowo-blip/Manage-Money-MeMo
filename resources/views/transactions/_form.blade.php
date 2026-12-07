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
            <label class="min-h-[44px] px-4 py-2 inline-flex items-center justify-center gap-2 rounded-xl border border-dashed border-teal-500 text-teal-700 dark:text-teal-300 bg-teal-50/50 dark:bg-teal-950/30 text-sm font-medium cursor-pointer hover:bg-teal-50 dark:hover:bg-teal-950/50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z"/>
                </svg>
                <span x-text="scanning ? 'Membaca struk...' : 'Scan Struk (Kamera)'"></span>
                <input type="file" accept="image/*" capture="environment" class="sr-only" @change="scanReceipt($event)" :disabled="scanning">
            </label>
            <p x-show="scanError" x-cloak x-text="scanError" class="text-xs text-rose-600 dark:text-rose-400"></p>
        </div>
    @endif

    <!-- 1. Nominal paling atas -->
    <div>
        <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nominal (Rp)</label>
        <input id="amount" x-ref="amountInput" name="amount" type="number" inputmode="numeric" min="1" required autofocus
               value="{{ old('amount', $transaction->amount ?? '') }}"
               placeholder="0"
               class="w-full min-h-[52px] rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-2xl font-bold">
        <x-input-error :messages="$errors->get('amount')" class="mt-1" />
    </div>

    <!-- 2. Tipe = 3 toggle -->
    <div>
        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Tipe</span>
        <input type="hidden" name="type" :value="type">
        <div class="grid grid-cols-3 gap-2">
            <button type="button" @click="type = 'expense'; categoryId = ''"
                    :class="type === 'expense' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-700'"
                    class="min-h-[44px] rounded-lg border text-sm font-medium transition">
                Pengeluaran
            </button>
            <button type="button" @click="type = 'income'; categoryId = ''"
                    :class="type === 'income' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-700'"
                    class="min-h-[44px] rounded-lg border text-sm font-medium transition">
                Pemasukan
            </button>
            <button type="button" @click="type = 'transfer'; categoryId = ''"
                    :class="type === 'transfer' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-700'"
                    class="min-h-[44px] rounded-lg border text-sm font-medium transition">
                Transfer
            </button>
        </div>
        <x-input-error :messages="$errors->get('type')" class="mt-1" />
    </div>

    <!-- 3. Dompet -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="wallet_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1"
                   x-text="type === 'transfer' ? 'Dari Dompet' : 'Dompet'">Dompet</label>
            <select id="wallet_id" name="wallet_id" required
                    class="w-full min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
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
            <label for="to_wallet_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ke Dompet</label>
            <select id="to_wallet_id" name="to_wallet_id" :required="type === 'transfer'"
                    class="w-full min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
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
        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori</span>
        <input type="hidden" name="category_id" :value="categoryId">
        <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
            @foreach ($categories as $cat)
                <button type="button"
                        x-show="type === '{{ $cat->type }}'"
                        @click="categoryId = '{{ $cat->id }}'"
                        :class="categoryId === '{{ $cat->id }}'
                            ? 'border-teal-600 bg-teal-50 dark:bg-teal-950/50 text-teal-700 dark:text-teal-300'
                            : 'border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300'"
                        class="min-h-[56px] p-2 rounded-xl border flex flex-col items-center justify-center gap-1 text-center transition">
                    <x-category-icon :name="$cat->icon" class="w-5 h-5" />
                    <span class="text-xs font-medium leading-tight truncate max-w-full">{{ $cat->name }}</span>
                </button>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
    </div>

    <!-- 5. Tanggal & Catatan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal</label>
            <input id="date" x-ref="dateInput" name="date" type="date" required
                   value="{{ old('date', isset($transaction) ? $transaction->date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                   class="w-full min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
            <x-input-error :messages="$errors->get('date')" class="mt-1" />
        </div>

        <div>
            <label for="note" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan (opsional)</label>
            <input id="note" x-ref="noteInput" name="note" type="text" maxlength="255"
                   value="{{ old('note', $transaction->note ?? '') }}"
                   placeholder="Maks 255 karakter"
                   class="w-full min-h-[44px] rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 text-sm">
            <x-input-error :messages="$errors->get('note')" class="mt-1" />
        </div>
    </div>

    <div class="pt-2 flex items-center gap-3">
        <button type="submit"
                class="min-h-[44px] px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium">
            Simpan
        </button>
        <a href="{{ route('transactions.index') }}"
           class="min-h-[44px] px-4 py-2.5 inline-flex items-center rounded-lg border border-gray-300 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-200">
            Batal
        </a>
    </div>
</div>
