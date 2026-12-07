@php
    $colors = ['#0f766e', '#1d4ed8', '#7c3aed', '#db2777', '#ea580c', '#16a34a', '#475569'];
@endphp

<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-semibold text-text mb-1">Nama Dompet</label>
        <input id="name" name="name" type="text" required maxlength="100"
               value="{{ old('name', $wallet->name ?? '') }}"
               placeholder="Contoh: BCA, Tunai, GoPay"
               class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text placeholder:text-text/45 focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>

    <div>
        <label for="type" class="block text-sm font-semibold text-text mb-1">Tipe</label>
        <select id="type" name="type" required
                class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
            @foreach (['cash' => 'Tunai', 'bank' => 'Bank', 'ewallet' => 'E-Wallet'] as $val => $label)
                <option value="{{ $val }}" @selected(old('type', $wallet->type ?? 'cash') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-1" />
    </div>

    <div>
        <label for="opening_balance" class="block text-sm font-semibold text-text mb-1">Saldo Awal (Rp)</label>
        <input id="opening_balance" name="opening_balance" type="number" inputmode="numeric" required
               value="{{ old('opening_balance', $wallet->opening_balance ?? 0) }}"
               class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm tabular-nums">
        <x-input-error :messages="$errors->get('opening_balance')" class="mt-1" />
    </div>

    <div>
        <span class="block text-sm font-semibold text-text mb-2">Warna</span>
        <div class="flex flex-wrap gap-3">
            @foreach ($colors as $c)
                <label class="cursor-pointer">
                    <input type="radio" name="color" value="{{ $c }}" class="sr-only peer"
                           @checked(old('color', $wallet->color ?? '#0f766e') === $c)>
                    <span class="block w-11 h-11 rounded-full border-2 border-transparent peer-checked:border-text peer-checked:scale-110 transition-transform"
                          style="background-color: {{ $c }}"></span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('color')" class="mt-1" />
    </div>

    <div class="pt-2 flex items-center gap-3">
        <button type="submit"
                class="min-h-[44px] px-5 py-2.5 rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
            Simpan
        </button>
        <a href="{{ route('wallets.index') }}"
           class="min-h-[44px] px-4 py-2.5 inline-flex items-center rounded-lg border border-muted bg-bg/50 text-sm font-semibold text-text hover:bg-accent-soft/60 transition-colors">
            Batal
        </a>
    </div>
</div>
