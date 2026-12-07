@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-1.5 rounded-full bg-accent text-sm font-semibold text-text border border-muted/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] focus-visible:ring-offset-2 focus-visible:ring-offset-bg transition-colors duration-150'
            : 'inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium text-text/85 hover:text-text hover:bg-surface focus:outline-none focus-visible:ring-2 focus-visible:ring-[#7D66B8] focus-visible:ring-offset-2 focus-visible:ring-offset-bg transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
