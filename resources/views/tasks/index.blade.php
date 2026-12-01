@extends('layouts.app')

@section('title', 'My Tasks - Task Manager')

@section('content')
    <section aria-labelledby="page-title-list" class="flex flex-col gap-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 id="page-title-list" class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">
                    My Tasks
                </h1>
                <p class="font-body text-body-md text-light-outline mt-1">
                    Manage and keep track of your tasks.
                </p>
            </div>
            <div class="shrink-0">
                <button id="btn-open-create"
                        type="button"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary hover:opacity-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary active:opacity-90 transition-colors duration-state-change shadow-sm">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                    <span class="font-label text-label-lg">Create Task</span>
                </button>
            </div>
        </div>

        <!-- Compact Task Overview (Quick Status Filters) -->
        <div aria-label="Task overview" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <button type="button"
                    data-stat-filter=""
                    class="text-left bg-light-surface border rounded-lg px-4 py-3 flex items-center justify-between hover:border-light-outline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change cursor-pointer border-light-outline-variant">
                <div>
                    <p class="font-label text-label-md text-light-outline">Total Tasks</p>
                    <p class="font-headline text-headline-md text-light-on-surface tabular-nums mt-0.5">{{ $stats['total'] }}</p>
                </div>
                <span class="w-9 h-9 rounded bg-light-surface-container text-light-outline flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">assignment</span>
                </span>
            </button>

            <button type="button"
                    data-stat-filter="Pending"
                    class="text-left bg-light-surface border rounded-lg px-4 py-3 flex items-center justify-between hover:border-light-outline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change cursor-pointer {{ $activeStatus === 'Pending' ? 'border-light-primary ring-2 ring-light-primary-container' : 'border-light-outline-variant' }}">
                <div>
                    <p class="font-label text-label-md text-light-outline">Pending</p>
                    <p class="font-headline text-headline-md text-light-on-surface tabular-nums mt-0.5">{{ $stats['pending'] }}</p>
                </div>
                <span class="w-9 h-9 rounded bg-status-pending-bg text-status-pending-text flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span>
                </span>
            </button>

            <button type="button"
                    data-stat-filter="In Progress"
                    class="text-left bg-light-surface border rounded-lg px-4 py-3 flex items-center justify-between hover:border-light-outline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change cursor-pointer {{ $activeStatus === 'In Progress' ? 'border-light-primary ring-2 ring-light-primary-container' : 'border-light-outline-variant' }}">
                <div>
                    <p class="font-label text-label-md text-light-outline">In Progress</p>
                    <p class="font-headline text-headline-md text-light-on-surface tabular-nums mt-0.5">{{ $stats['in_progress'] }}</p>
                </div>
                <span class="w-9 h-9 rounded bg-status-progress-bg text-status-progress-text flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">autorenew</span>
                </span>
            </button>

            <button type="button"
                    data-stat-filter="Completed"
                    class="text-left bg-light-surface border rounded-lg px-4 py-3 flex items-center justify-between hover:border-light-outline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change cursor-pointer {{ $activeStatus === 'Completed' ? 'border-light-primary ring-2 ring-light-primary-container' : 'border-light-outline-variant' }}">
                <div>
                    <p class="font-label text-label-md text-light-outline">Completed</p>
                    <p class="font-headline text-headline-md text-light-on-surface tabular-nums mt-0.5">{{ $stats['completed'] }}</p>
                </div>
                <span class="w-9 h-9 rounded bg-status-completed-bg text-status-completed-text flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                </span>
            </button>
        </div>

        <!-- Surface Container (Table & Kanban Board) -->
        <div class="bg-light-surface border border-light-outline-variant rounded-lg shadow-sm overflow-hidden">
            <!-- Search, Filtering & View Switcher Toolbar -->
            <form id="filter-form"
                  method="GET"
                  action="{{ route('tasks.index') }}"
                  class="p-4 border-b border-light-outline-variant flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-light-surface">
                <input id="view-mode-input" type="hidden" name="view" value="{{ $viewMode }}">

                <div class="flex flex-col sm:flex-row sm:items-center gap-3 flex-1 flex-wrap">
                    <!-- Search Input -->
                    <label class="relative flex items-center w-full sm:max-w-xs">
                        <span class="sr-only font-label text-label-md">Search tasks</span>
                        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                        <input id="search-input"
                               name="search"
                               type="search"
                               value="{{ $search }}"
                               autocomplete="off"
                               placeholder="Search tasks by title or description..."
                               class="w-full rounded border border-light-outline-variant bg-light-surface pl-9 pr-3 py-2 text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                    </label>

                    <!-- Status Filter Dropdown (Table view) -->
                    <div id="status-filter-wrapper" class="relative w-full sm:w-40 {{ $viewMode === 'board' ? 'hidden' : '' }}">
                        <label for="status-filter" class="sr-only">Filter by status</label>
                        <select id="status-filter"
                                name="status"
                                class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                            <option value="" @selected($activeStatus === null)>All Statuses</option>
                            @foreach ($statuses as $statusOption)
                                <option value="{{ $statusOption->value }}" @selected($activeStatus === $statusOption->value)>
                                    {{ $statusOption->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Priority Filter Dropdown -->
                    <div class="relative w-full sm:w-40">
                        <label for="priority-filter" class="sr-only">Filter by priority</label>
                        <select id="priority-filter"
                                name="priority"
                                class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                            <option value="" @selected($activePriority === null)>All Priorities</option>
                            @foreach ($priorities as $priorityOption)
                                <option value="{{ $priorityOption->value }}" @selected($activePriority === $priorityOption->value)>
                                    {{ $priorityOption->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tag Filter Dropdown -->
                    <div class="relative w-full sm:w-36">
                        <label for="tag-filter" class="sr-only">Filter by tag</label>
                        <select id="tag-filter"
                                name="tag"
                                class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none transition-colors duration-state-change">
                            <option value="" @selected($activeTag === null)>All Tags</option>
                            @foreach ($availableTags as $tagOption)
                                <option value="{{ $tagOption }}" @selected($activeTag === $tagOption)>
                                    {{ $tagOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start lg:self-auto">
                    <a id="btn-clear-filters"
                       href="{{ route('tasks.index', $viewMode === 'board' ? ['view' => 'board'] : []) }}"
                       class="{{ $hasFilters ? 'inline-flex' : 'hidden' }} items-center justify-center gap-gutter-xs px-3 py-2 rounded text-label-lg font-label text-light-primary hover:bg-light-secondary-container transition-colors duration-state-change whitespace-nowrap">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">close</span>
                        <span>Clear filters</span>
                    </a>

                    <!-- View Switcher: Table vs Kanban Board -->
                    <div role="group" aria-label="Task view mode" class="inline-flex rounded-lg bg-light-surface-container p-1 border border-light-outline-variant shrink-0">
                        <button id="btn-view-table"
                                type="button"
                                data-view="table"
                                aria-pressed="{{ $viewMode === 'table' ? 'true' : 'false' }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm transition-colors duration-state-change {{ $viewMode === 'table' ? 'bg-light-surface text-light-on-surface shadow-sm' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">table_rows</span>
                            <span class="font-label text-label-md">Table</span>
                        </button>
                        <button id="btn-view-board"
                                type="button"
                                data-view="board"
                                aria-pressed="{{ $viewMode === 'board' ? 'true' : 'false' }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm transition-colors duration-state-change {{ $viewMode === 'board' ? 'bg-light-surface text-light-on-surface shadow-sm' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">view_kanban</span>
                            <span class="font-label text-label-md">Board</span>
                        </button>
                    </div>
                </div>
            </form>

            @fragment('task-results')
                <div id="task-results-container">
                    @if (! $hasTasks)
                        <!-- Empty State: No Tasks Available -->
                        <div class="px-6 py-14 text-center flex flex-col items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-light-surface-container text-light-outline flex items-center justify-center mb-3">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">assignment</span>
                            </div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">No tasks yet</h2>
                            <p class="font-body text-body-md text-light-outline mt-1 max-w-sm">
                                Create your first task to start organizing and tracking your work.
                            </p>
                            <button id="btn-empty-create"
                                    type="button"
                                    class="mt-5 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2 rounded bg-light-primary text-light-on-primary hover:opacity-95 transition-colors duration-state-change shadow-sm">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                                <span class="font-label text-label-lg">Create Task</span>
                            </button>
                        </div>
                    @elseif ($tasks->isEmpty())
                        <!-- Empty State: No Matching Search / Filter Results -->
                        <div class="px-6 py-14 text-center flex flex-col items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-light-surface-container text-light-outline flex items-center justify-center mb-3">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">search_off</span>
                            </div>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">No matching tasks found</h2>
                            <p class="font-body text-body-md text-light-outline mt-1 max-w-sm">
                                No tasks match your current search query or selected filters.
                            </p>
                            <a id="btn-empty-clear"
                               href="{{ route('tasks.index', $viewMode === 'board' ? ['view' => 'board'] : []) }}"
                               class="mt-5 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2 rounded bg-light-surface text-light-on-surface border border-light-outline-variant hover:bg-light-surface-container transition-colors duration-state-change">
                                <span class="font-label text-label-lg">Clear filters</span>
                            </a>
                        </div>
                    @elseif ($viewMode === 'board')
                        <!-- 3-Column Kanban Board View -->
                        <div class="p-4 bg-light-surface-container-low">
                            <div id="kanban-grid" class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
                                @foreach ($statuses as $columnStatus)
                                    @php
                                        $columnTasks = $boardColumns->get($columnStatus->value, collect());
                                        $dotClass = match ($columnStatus) {
                                            \App\Enums\TaskStatus::Pending => 'bg-status-pending-text',
                                            \App\Enums\TaskStatus::InProgress => 'bg-status-progress-text',
                                            \App\Enums\TaskStatus::Completed => 'bg-status-completed-text',
                                        };
                                    @endphp
                                    <div class="bg-light-surface-container rounded-lg border border-light-outline-variant p-3 flex flex-col gap-3">
                                        <div class="flex items-center justify-between px-1">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full {{ $dotClass }}" aria-hidden="true"></span>
                                                <h2 class="font-label text-label-lg text-light-on-surface">{{ $columnStatus->label() }}</h2>
                                            </div>
                                            <span class="font-label text-label-md px-2 py-0.5 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface-variant tabular-nums">
                                                {{ $columnTasks->count() }}
                                            </span>
                                        </div>

                                        <div class="flex flex-col gap-3">
                                            @forelse ($columnTasks as $task)
                                                <article data-task-view="true"
                                                         data-update-url="{{ route('tasks.update', $task) }}"
                                                         data-delete-url="{{ route('tasks.destroy', $task) }}"
                                                         data-task-title="{{ $task->title }}"
                                                         data-task-description="{{ $task->description ?? '' }}"
                                                         data-task-status="{{ $task->status->value }}"
                                                         data-task-priority="{{ $task->priority->value }}"
                                                         data-task-tag="{{ $task->tag ?? '' }}"
                                                         data-task-created="{{ $task->created_at->format('M j, Y') }}"
                                                         data-task-updated="{{ $task->updated_at->format('M j, Y') }}"
                                                         class="bg-light-surface border border-light-outline-variant rounded-lg p-4 shadow-sm hover:border-light-outline hover:shadow-md transition-all duration-state-change flex flex-col gap-3 cursor-pointer">
                                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                                        <div class="flex items-center gap-1.5 flex-wrap">
                                                            <x-priority-badge :priority="$task->priority" />
                                                            <x-tag-chip :tag="$task->tag" :interactive="true" />
                                                        </div>
                                                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                                                            {{ $task->created_at->format('M j, Y') }}
                                                        </span>
                                                    </div>

                                                    <div class="flex flex-col gap-1">
                                                        <h3 class="font-title text-title-md text-light-on-surface">
                                                            <button type="button"
                                                                    data-action="view"
                                                                    class="text-left hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded">
                                                                {{ $task->title }}
                                                            </button>
                                                        </h3>
                                                        @if (filled($task->description))
                                                            <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-2">
                                                                {{ $task->description }}
                                                            </p>
                                                        @else
                                                            <p class="font-body text-body-sm text-light-outline/70 italic">
                                                                No description provided
                                                            </p>
                                                        @endif
                                                    </div>

                                                    <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between gap-2">
                                                        @include('tasks._status-select', ['task' => $task, 'statuses' => $statuses, 'compact' => true])

                                                        <div class="inline-flex items-center gap-gutter-xs">
                                                            <button type="button"
                                                                    data-action="edit"
                                                                    data-update-url="{{ route('tasks.update', $task) }}"
                                                                    data-task-title="{{ $task->title }}"
                                                                    data-task-description="{{ $task->description ?? '' }}"
                                                                    data-task-status="{{ $task->status->value }}"
                                                                    data-task-priority="{{ $task->priority->value }}"
                                                                    data-task-tag="{{ $task->tag ?? '' }}"
                                                                    aria-label="Edit {{ $task->title }}"
                                                                    class="inline-flex items-center justify-center w-7 h-7 rounded text-light-outline hover:text-light-primary hover:bg-light-secondary-container transition-colors duration-state-change">
                                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                                            </button>
                                                            <button type="button"
                                                                    data-action="delete"
                                                                    data-delete-url="{{ route('tasks.destroy', $task) }}"
                                                                    data-task-title="{{ $task->title }}"
                                                                    aria-label="Delete {{ $task->title }}"
                                                                    class="inline-flex items-center justify-center w-7 h-7 rounded text-light-outline hover:text-light-error hover:bg-light-error-container transition-colors duration-state-change">
                                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </article>
                                            @empty
                                                <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface px-4 py-8 text-center">
                                                    <p class="font-body text-body-sm text-light-outline">
                                                        No {{ strtolower($columnStatus->label()) }} tasks
                                                    </p>
                                                </div>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <!-- Task Table View -->
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-light-surface-container border-b border-light-outline-variant">
                                    <tr>
                                        <th scope="col" class="px-4 sm:px-6 py-3 text-light-on-surface-variant">
                                            <span class="font-label text-label-md uppercase tracking-wider">Task</span>
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-light-on-surface-variant whitespace-nowrap">
                                            <span class="font-label text-label-md uppercase tracking-wider">Priority</span>
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-light-on-surface-variant whitespace-nowrap">
                                            <span class="font-label text-label-md uppercase tracking-wider">Status</span>
                                        </th>
                                        <th scope="col" class="px-4 py-3 text-light-on-surface-variant whitespace-nowrap hidden md:table-cell">
                                            <span class="font-label text-label-md uppercase tracking-wider">Created Date</span>
                                        </th>
                                        <th scope="col" class="px-4 sm:px-6 py-3 text-right text-light-on-surface-variant whitespace-nowrap">
                                            <span class="font-label text-label-md uppercase tracking-wider">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="task-table-body" class="divide-y divide-light-outline-variant">
                                    @foreach ($tasks as $task)
                                        <tr data-task-view="true"
                                            data-update-url="{{ route('tasks.update', $task) }}"
                                            data-delete-url="{{ route('tasks.destroy', $task) }}"
                                            data-task-title="{{ $task->title }}"
                                            data-task-description="{{ $task->description ?? '' }}"
                                            data-task-status="{{ $task->status->value }}"
                                            data-task-priority="{{ $task->priority->value }}"
                                            data-task-tag="{{ $task->tag ?? '' }}"
                                            data-task-created="{{ $task->created_at->format('M j, Y') }}"
                                            data-task-updated="{{ $task->updated_at->format('M j, Y') }}"
                                            class="hover:bg-light-surface-container-low transition-colors duration-state-change cursor-pointer">
                                            <td class="px-4 sm:px-6 py-4 max-w-md">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <button type="button"
                                                            data-action="view"
                                                            class="text-left font-title text-title-md text-light-on-surface hover:text-light-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded">
                                                        {{ $task->title }}
                                                    </button>
                                                    <x-tag-chip :tag="$task->tag" :interactive="true" />
                                                </div>
                                                @if (filled($task->description))
                                                    <p class="font-body text-body-sm text-light-outline truncate mt-0.5">
                                                        {{ $task->description }}
                                                    </p>
                                                @else
                                                    <p class="font-body text-body-sm text-light-outline/70 italic mt-0.5">
                                                        No description provided
                                                    </p>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                <x-priority-badge :priority="$task->priority" />
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                @include('tasks._status-select', ['task' => $task, 'statuses' => $statuses])
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap tabular-nums text-light-outline hidden md:table-cell">
                                                <span class="font-body text-body-md">{{ $task->created_at->format('M j, Y') }}</span>
                                            </td>
                                            <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-right">
                                                <div class="inline-flex items-center gap-gutter-xs">
                                                    <button type="button"
                                                            data-action="edit"
                                                            data-update-url="{{ route('tasks.update', $task) }}"
                                                            data-task-title="{{ $task->title }}"
                                                            data-task-description="{{ $task->description ?? '' }}"
                                                            data-task-status="{{ $task->status->value }}"
                                                            data-task-priority="{{ $task->priority->value }}"
                                                            data-task-tag="{{ $task->tag ?? '' }}"
                                                            aria-label="Edit {{ $task->title }}"
                                                            class="inline-flex items-center justify-center w-8 h-8 rounded text-light-outline hover:text-light-primary hover:bg-light-secondary-container transition-colors duration-state-change">
                                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                                    </button>
                                                    <button type="button"
                                                            data-action="delete"
                                                            data-delete-url="{{ route('tasks.destroy', $task) }}"
                                                            data-task-title="{{ $task->title }}"
                                                            aria-label="Delete {{ $task->title }}"
                                                            class="inline-flex items-center justify-center w-8 h-8 rounded text-light-outline hover:text-light-error hover:bg-light-error-container transition-colors duration-state-change">
                                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer -->
                        <div class="px-4 sm:px-6 py-3.5 border-t border-light-outline-variant bg-light-surface flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <p class="font-body text-body-sm text-light-outline tabular-nums">
                                Showing {{ $tasks->firstItem() }}-{{ $tasks->lastItem() }} of {{ $tasks->total() }} {{ \Illuminate\Support\Str::plural('task', $tasks->total()) }}
                            </p>
                            {{ $tasks->links('tasks._pagination') }}
                        </div>
                    @endif
                </div>
            @endfragment
        </div>
    </section>

    @include('tasks._view-modal')
    @include('tasks._task-modal')
    @include('tasks._delete-modal')
    @include('tasks._status-modal')
@endsection

@push('scripts')
    <script>
        (function () {
            const viewModal = document.getElementById('view-task-modal');
            const viewStatusBadge = document.getElementById('view-status-badge');
            const viewStatusDot = document.getElementById('view-status-dot');
            const viewStatusLabel = document.getElementById('view-status-label');
            const viewPriorityBadge = document.getElementById('view-priority-badge');
            const viewTagChip = document.getElementById('view-tag-chip');
            const viewTaskTitle = document.getElementById('view-task-title');
            const viewTaskDesc = document.getElementById('view-task-description');
            const viewTaskCreated = document.getElementById('view-task-created');
            const viewTaskUpdated = document.getElementById('view-task-updated');
            let activeViewedTaskEl = null;

            const taskModal = document.getElementById('task-modal');
            const taskForm = document.getElementById('task-modal-form');
            const methodInput = document.getElementById('task-modal-method');
            const modeInput = document.getElementById('task-modal-mode');
            const actionInput = document.getElementById('task-modal-action');
            const dialogTitle = document.getElementById('dialog-task-title');
            const dialogDesc = document.getElementById('dialog-task-desc');
            const submitLabel = document.getElementById('dialog-submit-label');
            const titleInput = document.getElementById('dialog-title-input');
            const titleCount = document.getElementById('dialog-title-count');
            const titleError = document.getElementById('dialog-title-error');
            const descInput = document.getElementById('dialog-desc-input');
            const statusSelect = document.getElementById('dialog-status-select');
            const prioritySelect = document.getElementById('dialog-priority-select');
            const tagInput = document.getElementById('dialog-tag-input');

            const deleteDialog = document.getElementById('delete-dialog');
            const deleteForm = document.getElementById('delete-modal-form');
            const deleteTaskName = document.getElementById('delete-task-name');

            const statusDialog = document.getElementById('status-dialog');
            const statusForm = document.getElementById('status-modal-form');
            const statusValueInput = document.getElementById('status-modal-value');
            const statusTaskName = document.getElementById('status-task-name');
            const statusFromLabel = document.getElementById('status-from-label');
            const statusToLabel = document.getElementById('status-to-label');
            let pendingStatusSelect = null;

            const filterForm = document.getElementById('filter-form');
            const viewModeInput = document.getElementById('view-mode-input');
            const searchInput = document.getElementById('search-input');
            const statusFilterWrapper = document.getElementById('status-filter-wrapper');
            const statusFilter = document.getElementById('status-filter');
            const priorityFilter = document.getElementById('priority-filter');
            const tagFilter = document.getElementById('tag-filter');
            const clearFiltersBtn = document.getElementById('btn-clear-filters');
            const viewTableBtn = document.getElementById('btn-view-table');
            const viewBoardBtn = document.getElementById('btn-view-board');
            const statButtons = document.querySelectorAll('button[data-stat-filter]');
            let searchDebounceTimer = null;
            let activeFetchController = null;

            if (!viewModal || !taskModal || !taskForm || !deleteDialog || !deleteForm || !statusDialog || !statusForm) {
                return;
            }

            const storeUrl = taskModal.dataset.storeUrl;

            function updateTitleCount() {
                titleCount.textContent = titleInput.value.length + ' / 255';
            }

            function clearModalErrors() {
                titleError.classList.add('hidden');
                titleError.textContent = '';
                titleInput.removeAttribute('aria-invalid');
                titleInput.classList.remove('border-light-error', 'focus:border-light-error', 'focus:ring-light-error-container');
                titleInput.classList.add('border-light-outline-variant', 'focus:border-light-primary', 'focus:ring-light-primary-container');
                taskModal.querySelectorAll('[data-server-error="true"]').forEach(function (el) {
                    el.classList.add('hidden');
                });
            }

            function openCreateModal() {
                clearModalErrors();
                taskForm.action = storeUrl;
                actionInput.value = storeUrl;
                modeInput.value = 'create';
                methodInput.disabled = true;

                dialogTitle.textContent = 'Create New Task';
                dialogDesc.textContent = 'Fill in the task details below. Title is required.';
                submitLabel.textContent = 'Save Task';

                titleInput.value = '';
                descInput.value = '';
                statusSelect.value = 'Pending';
                prioritySelect.value = 'Medium';
                tagInput.value = '';
                updateTitleCount();

                taskModal.showModal();
                titleInput.focus();
            }

            function openEditModal(button) {
                clearModalErrors();
                const updateUrl = button.dataset.updateUrl;

                taskForm.action = updateUrl;
                actionInput.value = updateUrl;
                modeInput.value = 'edit';
                methodInput.disabled = false;

                dialogTitle.textContent = 'Edit Task';
                dialogDesc.textContent = 'Update the task details or change its current status.';
                submitLabel.textContent = 'Update Task';

                titleInput.value = button.dataset.taskTitle || '';
                descInput.value = button.dataset.taskDescription || '';
                statusSelect.value = button.dataset.taskStatus || 'Pending';
                prioritySelect.value = button.dataset.taskPriority || 'Medium';
                tagInput.value = button.dataset.taskTag || '';
                updateTitleCount();

                taskModal.showModal();
                titleInput.focus();
            }

            function openDeleteModal(button) {
                deleteForm.action = button.dataset.deleteUrl;
                deleteTaskName.textContent = '"' + (button.dataset.taskTitle || 'this task') + '"';
                deleteDialog.showModal();
            }

            function revertPendingStatusSelect() {
                if (!pendingStatusSelect) {
                    return;
                }

                pendingStatusSelect.value = pendingStatusSelect.dataset.currentStatus;
                pendingStatusSelect = null;
            }

            function openStatusModal(select) {
                const currentStatus = select.dataset.currentStatus;
                const nextStatus = select.value;

                if (currentStatus === nextStatus) {
                    return;
                }

                pendingStatusSelect = select;
                statusForm.action = select.dataset.statusUrl;
                statusValueInput.value = nextStatus;
                statusTaskName.textContent = '"' + (select.dataset.taskTitle || 'this task') + '"';
                statusFromLabel.textContent = currentStatus;
                statusToLabel.textContent = nextStatus;
                statusDialog.showModal();
            }

            function syncViewControls() {
                const isBoard = viewModeInput.value === 'board';

                statusFilterWrapper?.classList.toggle('hidden', isBoard);
                if (isBoard && statusFilter) {
                    statusFilter.value = '';
                }

                const activeClasses = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm transition-colors duration-state-change bg-light-surface text-light-on-surface shadow-sm';
                const inactiveClasses = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm transition-colors duration-state-change text-light-on-surface-variant hover:text-light-on-surface';

                if (viewTableBtn && viewBoardBtn) {
                    viewTableBtn.className = isBoard ? inactiveClasses : activeClasses;
                    viewBoardBtn.className = isBoard ? activeClasses : inactiveClasses;
                    viewTableBtn.setAttribute('aria-pressed', isBoard ? 'false' : 'true');
                    viewBoardBtn.setAttribute('aria-pressed', isBoard ? 'true' : 'false');
                }
            }

            function syncClearFiltersButton() {
                if (!clearFiltersBtn || !searchInput || !statusFilter || !priorityFilter || !tagFilter) {
                    return;
                }

                const isBoard = viewModeInput.value === 'board';
                const hasFilters =
                    searchInput.value.trim() !== '' ||
                    (!isBoard && statusFilter.value !== '') ||
                    priorityFilter.value !== '' ||
                    tagFilter.value !== '';

                clearFiltersBtn.classList.toggle('hidden', !hasFilters);
                clearFiltersBtn.classList.toggle('inline-flex', hasFilters);

                const clearUrl = new URL(filterForm.action, window.location.origin);
                if (isBoard) {
                    clearUrl.searchParams.set('view', 'board');
                }
                clearFiltersBtn.href = clearUrl.toString();
            }

            function buildFilterUrl(pageUrl) {
                if (pageUrl) {
                    return pageUrl;
                }

                const url = new URL(filterForm.action, window.location.origin);
                const isBoard = viewModeInput.value === 'board';
                const searchVal = searchInput.value.trim();
                const statusVal = statusFilter.value;
                const priorityVal = priorityFilter.value;
                const tagVal = tagFilter.value;

                if (isBoard) {
                    url.searchParams.set('view', 'board');
                }

                if (searchVal !== '') {
                    url.searchParams.set('search', searchVal);
                }

                if (!isBoard && statusVal !== '') {
                    url.searchParams.set('status', statusVal);
                }

                if (priorityVal !== '') {
                    url.searchParams.set('priority', priorityVal);
                }

                if (tagVal !== '') {
                    url.searchParams.set('tag', tagVal);
                }

                return url.toString();
            }

            function openViewModal(taskEl) {
                activeViewedTaskEl = taskEl;
                const status = taskEl.dataset.taskStatus || 'Pending';
                const priority = taskEl.dataset.taskPriority || 'Medium';
                const tag = taskEl.dataset.taskTag || '';
                const description = taskEl.dataset.taskDescription || '';

                const statusStyles = {
                    'Pending': {
                        pill: 'bg-status-pending-bg text-status-pending-text border-status-pending-border',
                        dot: 'bg-status-pending-text',
                    },
                    'In Progress': {
                        pill: 'bg-status-progress-bg text-status-progress-text border-status-progress-border',
                        dot: 'bg-status-progress-text',
                    },
                    'Completed': {
                        pill: 'bg-status-completed-bg text-status-completed-text border-status-completed-border',
                        dot: 'bg-status-completed-text',
                    },
                };
                const priorityStyles = {
                    'High': 'bg-light-error-container text-light-on-error-container',
                    'Medium': 'bg-status-pending-bg text-status-pending-text',
                    'Low': 'bg-light-surface-container text-light-on-surface-variant',
                };

                const sStyle = statusStyles[status] || statusStyles['Pending'];
                viewStatusBadge.className = 'inline-flex items-center gap-gutter-xs px-2.5 py-1 rounded-full border whitespace-nowrap font-label text-label-md ' + sStyle.pill;
                viewStatusDot.className = 'w-1.5 h-1.5 rounded-full ' + sStyle.dot;
                viewStatusLabel.textContent = status;

                const pStyle = priorityStyles[priority] || priorityStyles['Medium'];
                viewPriorityBadge.className = 'inline-flex items-center px-2 py-0.5 rounded font-label text-label-md ' + pStyle;
                viewPriorityBadge.textContent = priority;

                if (tag) {
                    viewTagChip.textContent = tag;
                    viewTagChip.classList.remove('hidden');
                    viewTagChip.classList.add('inline-flex');
                } else {
                    viewTagChip.textContent = '';
                    viewTagChip.classList.add('hidden');
                    viewTagChip.classList.remove('inline-flex');
                }

                viewTaskTitle.textContent = taskEl.dataset.taskTitle || '';
                if (description.trim() !== '') {
                    viewTaskDesc.textContent = description;
                    viewTaskDesc.className = 'font-body text-body-md text-light-on-surface-variant whitespace-pre-line break-words';
                } else {
                    viewTaskDesc.textContent = 'No description provided.';
                    viewTaskDesc.className = 'font-body text-body-md text-light-outline/70 italic';
                }

                viewTaskCreated.textContent = taskEl.dataset.taskCreated || '';
                viewTaskUpdated.textContent = taskEl.dataset.taskUpdated || '';
                viewModal.showModal();
            }

            function syncStatCards() {
                const isBoard = viewModeInput.value === 'board';
                const currentStatus = isBoard ? '' : (statusFilter?.value || '');

                statButtons.forEach(function (button) {
                    const target = button.dataset.statFilter || '';
                    const isActive = target !== '' && target === currentStatus;
                    button.classList.toggle('border-light-primary', isActive);
                    button.classList.toggle('ring-2', isActive);
                    button.classList.toggle('ring-light-primary-container', isActive);
                    button.classList.toggle('border-light-outline-variant', !isActive);
                });
            }

            function disableSubmitButton(form) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn || submitBtn.disabled) {
                    return;
                }

                const label = submitBtn.querySelector('span');
                if (label && !submitBtn.dataset.originalText) {
                    submitBtn.dataset.originalText = label.textContent;
                }

                submitBtn.disabled = true;
                if (label && submitBtn.dataset.loadingText) {
                    label.textContent = submitBtn.dataset.loadingText;
                }
            }

            window.addEventListener('pageshow', function (event) {
                if (!event.persisted) {
                    return;
                }

                [taskForm, statusForm, deleteForm].forEach(function (form) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    const label = submitBtn?.querySelector('span');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        if (label && submitBtn.dataset.originalText) {
                            label.textContent = submitBtn.dataset.originalText;
                        }
                    }
                });
            });

            async function fetchTaskResults(targetUrl) {
                const currentResults = document.getElementById('task-results-container');
                if (!currentResults) {
                    return;
                }

                if (activeFetchController) {
                    activeFetchController.abort();
                }

                activeFetchController = new AbortController();
                const url = buildFilterUrl(targetUrl);
                currentResults.classList.add('opacity-60', 'pointer-events-none');

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Tasks-Partial': '1',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        signal: activeFetchController.signal,
                    });

                    if (!response.ok) {
                        window.location.href = url;
                        return;
                    }

                    const html = await response.text();
                    currentResults.outerHTML = html;
                    window.history.replaceState({}, '', url);
                    syncViewControls();
                    syncStatCards();
                    syncClearFiltersButton();
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        window.location.href = url;
                    } else {
                        currentResults.classList.remove('opacity-60', 'pointer-events-none');
                    }
                }
            }

            document.getElementById('btn-open-create')?.addEventListener('click', openCreateModal);
            document.getElementById('btn-view-modal-close')?.addEventListener('click', () => viewModal.close());
            document.getElementById('btn-view-modal-done')?.addEventListener('click', () => viewModal.close());
            document.getElementById('btn-view-modal-edit')?.addEventListener('click', function () {
                const target = activeViewedTaskEl;
                viewModal.close();
                if (target) {
                    openEditModal(target);
                }
            });
            document.getElementById('btn-view-modal-delete')?.addEventListener('click', function () {
                const target = activeViewedTaskEl;
                viewModal.close();
                if (target) {
                    openDeleteModal(target);
                }
            });
            document.getElementById('btn-task-modal-close')?.addEventListener('click', () => taskModal.close());
            document.getElementById('btn-task-modal-cancel')?.addEventListener('click', () => taskModal.close());
            document.getElementById('btn-delete-cancel')?.addEventListener('click', () => deleteDialog.close());
            document.getElementById('btn-status-cancel')?.addEventListener('click', () => statusDialog.close());

            statusDialog.addEventListener('close', revertPendingStatusSelect);

            statButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const nextStatus = button.dataset.statFilter || '';
                    if (nextStatus !== '' && viewModeInput.value === 'board') {
                        viewModeInput.value = 'table';
                        syncViewControls();
                    }

                    if (nextStatus === '') {
                        statusFilter.value = '';
                    } else {
                        statusFilter.value = statusFilter.value === nextStatus ? '' : nextStatus;
                    }

                    syncStatCards();
                    syncClearFiltersButton();
                    clearTimeout(searchDebounceTimer);
                    fetchTaskResults();
                });
            });

            [viewTableBtn, viewBoardBtn].forEach(function (button) {
                button?.addEventListener('click', function () {
                    const nextView = button.dataset.view;
                    if (viewModeInput.value === nextView) {
                        return;
                    }

                    viewModeInput.value = nextView;
                    syncViewControls();
                    syncStatCards();
                    syncClearFiltersButton();
                    clearTimeout(searchDebounceTimer);
                    fetchTaskResults();
                });
            });

            filterForm?.addEventListener('submit', function (event) {
                event.preventDefault();
                clearTimeout(searchDebounceTimer);
                fetchTaskResults();
            });

            searchInput?.addEventListener('input', function () {
                syncClearFiltersButton();
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(function () {
                    fetchTaskResults();
                }, 200);
            });

            [statusFilter, priorityFilter, tagFilter].forEach(function (select) {
                select?.addEventListener('change', function () {
                    syncStatCards();
                    syncClearFiltersButton();
                    clearTimeout(searchDebounceTimer);
                    fetchTaskResults();
                });
            });

            clearFiltersBtn?.addEventListener('click', function (event) {
                event.preventDefault();
                searchInput.value = '';
                statusFilter.value = '';
                priorityFilter.value = '';
                tagFilter.value = '';
                syncStatCards();
                syncClearFiltersButton();
                clearTimeout(searchDebounceTimer);
                fetchTaskResults(clearFiltersBtn.href);
            });

            document.addEventListener('click', function (event) {
                if (event.target.closest('#btn-empty-create')) {
                    openCreateModal();
                    return;
                }

                const emptyClear = event.target.closest('#btn-empty-clear');
                if (emptyClear) {
                    event.preventDefault();
                    searchInput.value = '';
                    statusFilter.value = '';
                    priorityFilter.value = '';
                    tagFilter.value = '';
                    syncStatCards();
                    syncClearFiltersButton();
                    fetchTaskResults(emptyClear.href);
                    return;
                }

                const tagButton = event.target.closest('#task-results-container button[data-tag-filter]');
                if (tagButton) {
                    const selectedTag = tagButton.dataset.tagFilter || '';
                    tagFilter.value = tagFilter.value === selectedTag ? '' : selectedTag;
                    syncClearFiltersButton();
                    clearTimeout(searchDebounceTimer);
                    fetchTaskResults();
                    return;
                }

                const pageLink = event.target.closest('nav[aria-label="Task pagination"] a');
                if (pageLink) {
                    event.preventDefault();
                    fetchTaskResults(pageLink.href);
                    return;
                }

                const actionButton = event.target.closest('#task-results-container button[data-action]');
                if (actionButton) {
                    if (actionButton.dataset.action === 'edit') {
                        openEditModal(actionButton);
                        return;
                    }
                    if (actionButton.dataset.action === 'delete') {
                        openDeleteModal(actionButton);
                        return;
                    }
                    if (actionButton.dataset.action === 'view') {
                        const container = actionButton.closest('[data-task-view="true"]');
                        if (container) {
                            openViewModal(container);
                        }
                        return;
                    }
                }

                const taskContainer = event.target.closest('#task-results-container [data-task-view="true"]');
                if (taskContainer && !event.target.closest('button, select, option, a')) {
                    openViewModal(taskContainer);
                }
            });

            document.addEventListener('change', function (event) {
                const select = event.target.closest('#task-results-container select[data-action="status-change"]');
                if (!select) {
                    return;
                }

                openStatusModal(select);
            });

            titleInput.addEventListener('input', function () {
                updateTitleCount();
                if (titleInput.value.trim().length > 0 && titleInput.value.length <= 255) {
                    clearModalErrors();
                }
            });

            taskForm.addEventListener('submit', function (event) {
                const value = titleInput.value.trim();
                if (!value) {
                    event.preventDefault();
                    titleError.textContent = 'Task title is required.';
                    titleError.classList.remove('hidden');
                    titleInput.setAttribute('aria-invalid', 'true');
                    titleInput.classList.remove('border-light-outline-variant', 'focus:border-light-primary', 'focus:ring-light-primary-container');
                    titleInput.classList.add('border-light-error', 'focus:border-light-error', 'focus:ring-light-error-container');
                    titleInput.focus();
                    return;
                }

                disableSubmitButton(taskForm);
            });

            [statusForm, deleteForm].forEach(function (form) {
                form.addEventListener('submit', function () {
                    disableSubmitButton(form);
                });
            });

            [viewModal, taskModal, deleteDialog, statusDialog].forEach(function (dialog) {
                dialog.addEventListener('click', function (event) {
                    if (event.target === dialog) {
                        dialog.close();
                    }
                });
            });

            if (taskModal.dataset.openOnLoad === 'true') {
                taskModal.showModal();
            }
        })();
    </script>
@endpush
