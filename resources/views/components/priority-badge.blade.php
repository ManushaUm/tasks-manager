@props(['priority'])

@php
    $value = $priority instanceof \BackedEnum ? $priority->value : (string) $priority;

    $classes = match ($value) {
        'High' => 'bg-light-error-container text-light-on-error-container',
        'Medium' => 'bg-status-pending-bg text-status-pending-text',
        default => 'bg-light-surface-container text-light-on-surface-variant',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2 py-0.5 rounded font-label text-label-md ' . $classes]) }}>
    {{ $value }}
</span>
