<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tasks\UpdateTaskStatusRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;

class TaskStatusController extends Controller
{
    /**
     * Update only the status of an existing task owned by the authenticated user.
     */
    public function update(UpdateTaskStatusRequest $request, Task $task): RedirectResponse
    {
        $task->update([
            'status' => $request->validated('status'),
        ]);

        return redirect()
            ->back(fallback: route('tasks.index'))
            ->with('status', 'Task status updated successfully.');
    }
}
