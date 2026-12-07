@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-text bg-accent-soft border border-muted rounded-lg px-3 py-2']) }}>
        {{ $status }}
    </div>
@endif
