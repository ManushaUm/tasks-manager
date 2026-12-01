@props(['status'])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;

    $styles = match ($value) {
        'Pending' => [
            'pill' => 'bg-status-pending-bg text-status-pending-text border-status-pending-border',
            'dot' => 'bg-status-pending-text',
        ],
        'In Progress' => [
            'pill' => 'bg-status-progress-bg text-status-progress-text border-status-progress-border',
            'dot' => 'bg-status-progress-text',
        ],
        'Completed' => [
            'pill' => 'bg-status-completed-bg text-status-completed-text border-status-completed-border',
            'dot' => 'bg-status-completed-text',
        ],
        default => [
            'pill' => 'bg-light-surface-container text-light-on-surface-variant border-light-outline-variant',
            'dot' => 'bg-light-outline',
        ],
    };
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex items-center gap-gutter-xs px-2.5 py-1 rounded-full border whitespace-nowrap ' . $styles['pill']]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $styles['dot'] }}" aria-hidden="true"></span>
    <span class="font-label text-label-md">{{ $value }}</span>
</span>
