<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-semibold text-text mb-1">Nama Kategori</label>
        <input id="name" name="name" type="text" required maxlength="100"
               value="{{ old('name', $category->name ?? '') }}"
               class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
        <x-input-error :messages="$errors->get('name')" class="mt-1" />
    </div>

    <div>
        <label for="type" class="block text-sm font-semibold text-text mb-1">Tipe</label>
        <select id="type" name="type" required
                class="w-full min-h-[44px] rounded-lg border-muted bg-bg/50 text-text focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 text-sm">
            <option value="expense" @selected(old('type', $category->type ?? 'expense') === 'expense')>Pengeluaran</option>
            <option value="income" @selected(old('type', $category->type ?? 'expense') === 'income')>Pemasukan</option>
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-1" />
    </div>

    <div>
        <span class="block text-sm font-semibold text-text mb-2">Ikon</span>
        <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
            @foreach ($icons as $key => $label)
                <label class="cursor-pointer">
                    <input type="radio" name="icon" value="{{ $key }}" class="sr-only peer"
                           @checked(old('icon', $category->icon ?? 'ellipsis') === $key)>
                    <span class="min-h-[48px] flex flex-col items-center justify-center gap-1 p-2 rounded-lg border border-muted bg-bg/50 text-text/80 peer-checked:border-text/75 peer-checked:bg-accent peer-checked:text-text hover:bg-accent-soft/60 transition-colors">
                        <x-category-icon :name="$key" class="w-5 h-5" />
                        <span class="text-[11px] font-medium truncate max-w-full">{{ $label }}</span>
                    </span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('icon')" class="mt-1" />
    </div>

    <div class="pt-2 flex items-center gap-3">
        <button type="submit"
                class="min-h-[44px] px-5 py-2.5 rounded-lg bg-accent hover:brightness-95 text-text border border-muted text-sm font-semibold transition">
            Simpan
        </button>
        <a href="{{ route('categories.index') }}"
           class="min-h-[44px] px-4 py-2.5 inline-flex items-center rounded-lg border border-muted bg-bg/50 text-sm font-semibold text-text hover:bg-accent-soft/60 transition-colors">
            Batal
        </a>
    </div>
</div>
