<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\Tasks\StoreTaskRequest;
use App\Http\Requests\Tasks\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a filterable table or Kanban board of the authenticated user's tasks.
     */
    public function index(Request $request): View|RedirectResponse|string
    {
        $user = $request->user();
        $viewMode = $request->string('view')->toString() === 'board' ? 'board' : 'table';
        $search = $request->string('search')->trim()->toString();
        $activeStatus = $viewMode === 'table'
            ? TaskStatus::tryFrom($request->string('status')->trim()->toString())?->value
            : null;
        $activePriority = TaskPriority::tryFrom($request->string('priority')->trim()->toString())?->value;
        $activeTag = $request->string('tag')->trim()->toString();
        $activeTag = $activeTag === '' ? null : $activeTag;

        // Compute all four overview counts in one grouped query using the (user_id, status) index.
        $countsByStatus = $user->tasks()
            ->toBase()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $stats = [
            'total' => (int) $countsByStatus->sum(),
            'pending' => (int) ($countsByStatus[TaskStatus::Pending->value] ?? 0),
            'in_progress' => (int) ($countsByStatus[TaskStatus::InProgress->value] ?? 0),
            'completed' => (int) ($countsByStatus[TaskStatus::Completed->value] ?? 0),
        ];

        $availableTags = $user->tasks()
            ->toBase()
            ->whereNotNull('tag')
            ->where('tag', '!=', '')
            ->distinct()
            ->orderBy('tag')
            ->pluck('tag');

        $filteredQuery = $user->tasks()
            ->search($search)
            ->withStatus($activeStatus)
            ->withPriority($activePriority)
            ->withTag($activeTag)
            ->orderedByPriority();

        $tasks = $viewMode === 'board'
            ? $filteredQuery->get()
            : $filteredQuery->paginate(10)->withQueryString();

        if ($viewMode === 'table' && $tasks->currentPage() > 1 && $tasks->isEmpty() && $tasks->total() > 0) {
            if (! $request->hasHeader('X-Tasks-Partial')) {
                return redirect()->to($tasks->url($tasks->lastPage()));
            }

            $tasks = $filteredQuery->paginate(10, ['*'], 'page', $tasks->lastPage())->withQueryString();
        }

        $boardColumns = $viewMode === 'board'
            ? collect(TaskStatus::cases())->mapWithKeys(fn (TaskStatus $status): array => [
                $status->value => $tasks->filter(fn (Task $task): bool => $task->status === $status)->values(),
            ])
            : collect();

        $view = view('tasks.index', [
            'viewMode' => $viewMode,
            'tasks' => $tasks,
            'boardColumns' => $boardColumns,
            'stats' => $stats,
            'search' => $search,
            'activeStatus' => $activeStatus,
            'activePriority' => $activePriority,
            'activeTag' => $activeTag,
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
            'availableTags' => $availableTags,
            'hasTasks' => $stats['total'] > 0,
            'hasFilters' => $search !== '' || $activeStatus !== null || $activePriority !== null || $activeTag !== null,
        ]);

        if ($request->hasHeader('X-Tasks-Partial')) {
            return $view->fragment('task-results');
        }

        return $view;
    }

    /**
     * Store a newly created task for the authenticated user.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $request->user()->tasks()->create(
            $request->safe()->only(['title', 'description', 'status', 'priority', 'tag'])
        );

        return redirect()
            ->back(fallback: route('tasks.index'))
            ->with('status', 'Task created successfully.');
    }

    /**
     * Update an existing task owned by the authenticated user.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $task->update(
            $request->safe()->only(['title', 'description', 'status', 'priority', 'tag'])
        );

        return redirect()
            ->back(fallback: route('tasks.index'))
            ->with('status', 'Task updated successfully.');
    }

    /**
     * Soft-delete a task owned by the authenticated user and provide an undo link.
     */
    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->back(fallback: route('tasks.index'))
            ->with('status', 'Task deleted successfully.')
            ->with('undo_url', route('tasks.restore', $task->id));
    }

    /**
     * Restore a recently soft-deleted task owned by the authenticated user.
     */
    public function restore(Task $task): RedirectResponse
    {
        Gate::authorize('restore', $task);

        if ($task->trashed()) {
            $task->restore();
        }

        return redirect()
            ->back(fallback: route('tasks.index'))
            ->with('status', 'Task restored successfully.');
    }
}
