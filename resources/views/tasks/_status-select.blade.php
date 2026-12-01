@props(['task', 'statuses', 'compact' => false])

@php
    $statusColorClasses = match ($task->status) {
        \App\Enums\TaskStatus::Pending => 'bg-status-pending-bg text-status-pending-text border-status-pending-border',
        \App\Enums\TaskStatus::InProgress => 'bg-status-progress-bg text-status-progress-text border-status-progress-border',
        \App\Enums\TaskStatus::Completed => 'bg-status-completed-bg text-status-completed-text border-status-completed-border',
    };

    $sizeClasses = $compact ? 'pl-2.5 pr-6 py-0.5' : 'pl-3 pr-7 py-1';
@endphp

<select data-action="status-change"
        data-status-url="{{ route('tasks.status.update', $task) }}"
        data-task-title="{{ $task->title }}"
        data-current-status="{{ $task->status->value }}"
        aria-label="Change status for {{ $task->title }}"
        class="rounded-full border {{ $sizeClasses }} font-label text-label-md cursor-pointer focus:outline-none focus:ring-2 focus:ring-light-primary-container transition-colors duration-state-change {{ $statusColorClasses }}">
    @foreach ($statuses as $statusOption)
        <option value="{{ $statusOption->value }}"
                @selected($task->status === $statusOption)
                class="bg-light-surface text-light-on-surface">
            {{ $statusOption->label() }}
        </option>
    @endforeach
</select>
