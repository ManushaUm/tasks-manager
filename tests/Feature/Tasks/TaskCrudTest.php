<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a task for the authenticated user and flashes a success message', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('tasks.store'), [
        'title' => 'Write Pest CRUD tests',
        'description' => 'Verify creation, editing, and deletion.',
        'status' => TaskStatus::InProgress->value,
        'priority' => TaskPriority::High->value,
        'tag' => '  Testing  ',
    ]);

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHas('status', 'Task created successfully.');
    $this->assertDatabaseHas(Task::class, [
        'user_id' => $user->id,
        'title' => 'Write Pest CRUD tests',
        'description' => 'Verify creation, editing, and deletion.',
        'status' => TaskStatus::InProgress->value,
        'priority' => TaskPriority::High->value,
        'tag' => 'Testing',
    ]);
});

it('validates required and max-length rules when creating a task', function (array $payload, string $field, string $expectedMessage) {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('tasks.index'))
        ->post(route('tasks.store'), $payload);

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHasErrors([$field => $expectedMessage]);
    expect(Task::query()->count())->toBe(0);
})->with([
    'missing title' => [
        ['title' => '', 'description' => 'Notes', 'status' => TaskStatus::Pending->value, 'priority' => TaskPriority::Medium->value],
        'title',
        'Task title is required.',
    ],
    'title over 255 characters' => [
        ['title' => str_repeat('a', 256), 'description' => null, 'status' => TaskStatus::Pending->value, 'priority' => TaskPriority::Medium->value],
        'title',
        'Task title cannot exceed 255 characters.',
    ],
]);

it('rejects an invalid status, priority, or oversized tag when creating a task', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('tasks.index'))
        ->post(route('tasks.store'), [
            'title' => 'Valid Title',
            'status' => 'InvalidStatus',
            'priority' => 'Urgent',
            'tag' => str_repeat('t', 51),
        ]);

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHasErrors(['status', 'priority', 'tag']);
    expect(Task::query()->count())->toBe(0);
});

it('updates an existing task owned by the authenticated user', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->pending()->create([
        'title' => 'Original Title',
        'description' => 'Original description',
        'priority' => TaskPriority::Low,
        'tag' => 'Docs',
    ]);

    $response = $this->actingAs($user)->put(route('tasks.update', $task), [
        'title' => 'Updated Title',
        'description' => 'Updated description',
        'status' => TaskStatus::Completed->value,
        'priority' => TaskPriority::High->value,
        'tag' => 'Backend',
    ]);

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHas('status', 'Task updated successfully.');
    $this->assertDatabaseHas(Task::class, [
        'id' => $task->id,
        'title' => 'Updated Title',
        'description' => 'Updated description',
        'status' => TaskStatus::Completed->value,
        'priority' => TaskPriority::High->value,
        'tag' => 'Backend',
    ]);
});

it('preserves existing task data when update validation fails', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->pending()->create([
        'title' => 'Keep This Title',
    ]);

    $response = $this->actingAs($user)
        ->from(route('tasks.index'))
        ->put(route('tasks.update', $task), [
            'title' => '',
            'status' => TaskStatus::Completed->value,
            'priority' => TaskPriority::High->value,
        ]);

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHasErrors(['title' => 'Task title is required.']);
    expect($task->fresh()->title)->toBe('Keep This Title');
    expect($task->fresh()->status)->toBe(TaskStatus::Pending);
});

it('forbids updating another user task', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $task = Task::factory()->for($owner)->pending()->create([
        'title' => 'Owner Task',
    ]);

    $response = $this->actingAs($otherUser)->put(route('tasks.update', $task), [
        'title' => 'Tampered Title',
        'status' => TaskStatus::Completed->value,
        'priority' => TaskPriority::High->value,
    ]);

    $response->assertForbidden();
    expect($task->fresh()->title)->toBe('Owner Task');
});

it('soft-deletes a task owned by the authenticated user and flashes an undo link', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->create();

    $response = $this->actingAs($user)->delete(route('tasks.destroy', $task));

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHas('status', 'Task deleted successfully.');
    $response->assertSessionHas('undo_url', route('tasks.restore', $task->id));
    $this->assertSoftDeleted($task);
});

it('restores a soft-deleted task owned by the authenticated user', function () {
    $user = User::factory()->create();
    $task = Task::factory()->for($user)->create(['title' => 'Restorable Task']);
    $task->delete();

    $response = $this->actingAs($user)->patch(route('tasks.restore', $task->id));

    $response->assertRedirect(route('tasks.index'));
    $response->assertSessionHas('status', 'Task restored successfully.');
    $this->assertNotSoftDeleted($task);
});

it('forbids restoring another user soft-deleted task', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $task = Task::factory()->for($owner)->create();
    $task->delete();

    $response = $this->actingAs($otherUser)->patch(route('tasks.restore', $task->id));

    $response->assertForbidden();
    $this->assertSoftDeleted($task);
});

it('redirects guests away from restoring a soft-deleted task', function () {
    $task = Task::factory()->create();
    $task->delete();

    $response = $this->patch(route('tasks.restore', $task->id));

    $response->assertRedirect(route('login'));
    $this->assertSoftDeleted($task);
});

it('forbids deleting another user task', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $task = Task::factory()->for($owner)->create();

    $response = $this->actingAs($otherUser)->delete(route('tasks.destroy', $task));

    $response->assertForbidden();
    $this->assertModelExists($task);
});

it('redirects guests away from task write endpoints', function (string $method, string $routeName) {
    $task = Task::factory()->create();
    $url = $routeName === 'tasks.store'
        ? route($routeName)
        : route($routeName, $task);

    $response = $this->{$method}($url, [
        'title' => 'Test',
        'status' => TaskStatus::Pending->value,
        'priority' => TaskPriority::Medium->value,
    ]);

    $response->assertRedirect(route('login'));
})->with([
    'store' => ['post', 'tasks.store'],
    'update' => ['put', 'tasks.update'],
    'delete' => ['delete', 'tasks.destroy'],
]);
