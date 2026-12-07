<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[40px] px-4 py-2 bg-bg hover:bg-accent/40 active:bg-accent/55 border border-text/70 rounded-lg font-semibold text-xs text-text uppercase tracking-wider focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] focus-visible:ring-offset-2 focus-visible:ring-offset-bg disabled:opacity-40 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
