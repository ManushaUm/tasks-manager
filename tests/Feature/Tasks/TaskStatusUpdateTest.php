<?php

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders an inline status dropdown on the tasks listing page', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->inProgress()->create([
        'title' => 'Dropdown Status Task',
    ]);

    $response = $this->actingAs($user)->get(route('tasks.index'));

    $response->assertOk();
    $response->assertSee('data-action="status-change"', false);
    $response->assertSee(route('tasks.status.update', $task), false);
});

it('updates task status directly via patch endpoint and flashes a success message', function (TaskStatus $nextStatus) {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->pending()->create([
        'title' => 'Inline Status Task',
    ]);

    $response = $this->actingAs($user)
        ->from(route('tasks.index', ['page' => 2]))
        ->patch(route('tasks.status.update', $task), [
            'status' => $nextStatus->value,
        ]);

    $response->assertRedirect(route('tasks.index', ['page' => 2]));
    $response->assertSessionHas('status', 'Task status updated successfully.');
    expect($task->fresh()->status)->toBe($nextStatus);
})->with([
    'in progress' => [TaskStatus::InProgress],
    'completed' => [TaskStatus::Completed],
]);

it('rejects invalid status values on the status update endpoint', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->pending()->create();

    $response = $this->actingAs($user)
        ->from(route('tasks.index'))
        ->patch(route('tasks.status.update', $task), [
            'status' => 'Archived',
        ]);

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHasErrors(['status']);
    expect($task->fresh()->status)->toBe(TaskStatus::Pending);
});

it('forbids updating status of another user task', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $task = Task::factory()->for($owner)->pending()->create();

    $response = $this->actingAs($otherUser)->patch(route('tasks.status.update', $task), [
        'status' => TaskStatus::Completed->value,
    ]);

    $response->assertForbidden();
    expect($task->fresh()->status)->toBe(TaskStatus::Pending);
});

it('redirects guests away from the status update endpoint', function () {
    $task = Task::factory()->pending()->create();

    $response = $this->patch(route('tasks.status.update', $task), [
        'status' => TaskStatus::Completed->value,
    ]);

    $response->assertRedirect(route('login'));
    expect($task->fresh()->status)->toBe(TaskStatus::Pending);
});
