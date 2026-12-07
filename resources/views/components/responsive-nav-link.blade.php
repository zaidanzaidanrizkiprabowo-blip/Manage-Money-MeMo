@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-3.5 py-2.5 rounded-lg bg-accent text-start text-sm font-semibold text-text border border-muted/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] transition-colors duration-150'
            : 'block w-full px-3.5 py-2.5 rounded-lg text-start text-sm font-medium text-text/85 hover:text-text hover:bg-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
