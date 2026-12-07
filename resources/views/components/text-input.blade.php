@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-bg/50 border border-muted text-text placeholder:text-text/45 focus:border-[#7D66B8] focus:ring-2 focus:ring-[#7D66B8]/35 rounded-lg text-sm transition-colors duration-150 disabled:opacity-50']) }}>
