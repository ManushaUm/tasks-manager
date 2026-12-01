<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests to the login screen when visiting tasks', function () {
    $response = $this->get(route('tasks.index'));

    $response->assertRedirect(route('login'));
});

it('displays only tasks belonging to the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Task::factory()->for($user)->create(['title' => 'My Personal Task']);
    Task::factory()->for($otherUser)->create(['title' => 'Another User Secret Task']);

    $response = $this->actingAs($user)->get(route('tasks.index'));

    $response->assertOk();
    $response->assertSee('My Personal Task');
    $response->assertDontSee('Another User Secret Task');
});

it('computes overview statistics for all user tasks even when filtered', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->pending()->count(2)->create();
    Task::factory()->for($user)->inProgress()->count(3)->create();
    Task::factory()->for($user)->completed()->count(1)->create();

    $response = $this->actingAs($user)->get(route('tasks.index', [
        'status' => TaskStatus::Completed->value,
    ]));

    $response->assertOk();
    $response->assertViewHas('stats', [
        'total' => 6,
        'pending' => 2,
        'in_progress' => 3,
        'completed' => 1,
    ]);
});

it('filters tasks by search keyword in title or description', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->create([
        'title' => 'Implement Eloquent Task model',
        'description' => 'Configure casts and scopes.',
    ]);
    Task::factory()->for($user)->create([
        'title' => 'Review deployment checklist',
        'description' => 'Verify MySQL connection settings.',
    ]);
    Task::factory()->for($user)->create([
        'title' => 'Unrelated item',
        'description' => 'Nothing relevant here.',
    ]);

    $byTitle = $this->actingAs($user)->get(route('tasks.index', ['search' => 'Eloquent']));
    $byDescription = $this->actingAs($user)->get(route('tasks.index', ['search' => 'MySQL']));

    $byTitle->assertOk();
    $byTitle->assertSee('Implement Eloquent Task model');
    $byTitle->assertDontSee('Review deployment checklist');

    $byDescription->assertOk();
    $byDescription->assertSee('Review deployment checklist');
    $byDescription->assertDontSee('Unrelated item');
});

it('filters tasks by status and ignores invalid status values', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->pending()->create(['title' => 'Pending Task Item']);
    Task::factory()->for($user)->completed()->create(['title' => 'Completed Task Item']);

    $filtered = $this->actingAs($user)->get(route('tasks.index', [
        'status' => TaskStatus::Pending->value,
    ]));

    $filtered->assertOk();
    $filtered->assertSee('Pending Task Item');
    $filtered->assertDontSee('Completed Task Item');

    $invalid = $this->actingAs($user)->get(route('tasks.index', [
        'status' => 'UnknownStatus',
    ]));

    $invalid->assertOk();
    $invalid->assertSee('Pending Task Item');
    $invalid->assertSee('Completed Task Item');
});

it('displays the empty workspace state when the user has no tasks', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('tasks.index'));

    $response->assertOk();
    $response->assertSee('No tasks yet');
    $response->assertDontSee('No matching tasks found');
});

it('displays the filtered empty state when no tasks match active filters', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->pending()->create(['title' => 'Existing Task']);

    $response = $this->actingAs($user)->get(route('tasks.index', [
        'search' => 'NonExistentKeyword',
    ]));

    $response->assertOk();
    $response->assertSee('No matching tasks found');
    $response->assertSee('Clear filters');
});

it('paginates tasks at 10 per page and preserves query filters across pages', function () {
    $user = User::factory()->create();

    foreach (range(1, 12) as $number) {
        Task::factory()->for($user)->inProgress()->create([
            'title' => sprintf('Filterable Task %02d', $number),
            'created_at' => now()->subMinutes(20 - $number),
        ]);
    }
    Task::factory()->for($user)->pending()->create(['title' => 'Ignored Pending Task']);

    $pageOne = $this->actingAs($user)->get(route('tasks.index', [
        'search' => 'Filterable',
        'status' => TaskStatus::InProgress->value,
    ]));

    $pageOne->assertOk();
    $pageOne->assertSee('Showing 1-10 of 12 tasks');
    $pageOne->assertSee('Filterable Task 12');
    $pageOne->assertDontSee('Filterable Task 01');
    $pageOne->assertSee('page=2', false);
    $pageOne->assertSee('search=Filterable', false);

    $pageTwo = $this->actingAs($user)->get(route('tasks.index', [
        'search' => 'Filterable',
        'status' => TaskStatus::InProgress->value,
        'page' => 2,
    ]));

    $pageTwo->assertOk();
    $pageTwo->assertSee('Showing 11-12 of 12 tasks');
    $pageTwo->assertSee('Filterable Task 01');
    $pageTwo->assertDontSee('Ignored Pending Task');
});

it('returns only the task-results fragment for realtime partial requests', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->pending()->create(['title' => 'Realtime Match Task']);
    Task::factory()->for($user)->completed()->create(['title' => 'Hidden Completed Task']);

    $response = $this->actingAs($user)
        ->withHeader('X-Tasks-Partial', '1')
        ->get(route('tasks.index', ['search' => 'Realtime']));

    $response->assertOk();
    $response->assertSee('Realtime Match Task');
    $response->assertDontSee('Hidden Completed Task');
    $response->assertDontSee('<header', false);
});

it('filters tasks by priority and tag', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->highPriority()->create([
        'title' => 'High Backend Task',
        'tag' => 'Backend',
    ]);
    Task::factory()->for($user)->lowPriority()->create([
        'title' => 'Low Backend Task',
        'tag' => 'Backend',
    ]);
    Task::factory()->for($user)->highPriority()->create([
        'title' => 'High Frontend Task',
        'tag' => 'Frontend',
    ]);

    $response = $this->actingAs($user)->get(route('tasks.index', [
        'priority' => TaskPriority::High->value,
        'tag' => 'Backend',
    ]));

    $response->assertOk();
    $response->assertSee('High Backend Task');
    $response->assertDontSee('Low Backend Task');
    $response->assertDontSee('High Frontend Task');
});

it('renders the 3-column kanban board view with tasks grouped by status', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->pending()->highPriority()->create([
        'title' => 'Board Pending Task',
        'tag' => 'Backend',
    ]);
    Task::factory()->for($user)->inProgress()->create([
        'title' => 'Board Progress Task',
        'tag' => 'Frontend',
    ]);
    Task::factory()->for($user)->completed()->lowPriority()->create([
        'title' => 'Board Completed Task',
        'tag' => 'Testing',
    ]);

    $response = $this->actingAs($user)->get(route('tasks.index', ['view' => 'board']));

    $response->assertOk();
    $response->assertSee('id="kanban-grid"', false);
    $response->assertSee('Board Pending Task');
    $response->assertSee('Board Progress Task');
    $response->assertSee('Board Completed Task');
    $response->assertDontSee('Showing 1-3 of 3 tasks');
});

it('redirects out-of-range pagination requests back to the last valid page', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->count(5)->create();

    $response = $this->actingAs($user)->get(route('tasks.index', ['page' => 2]));

    $response->assertRedirect(route('tasks.index', ['page' => 1]));

    $partial = $this->actingAs($user)
        ->withHeader('X-Tasks-Partial', '1')
        ->get(route('tasks.index', ['page' => 2]));

    $partial->assertOk();
    $partial->assertSee('Showing 1-5 of 5 tasks');
});

it('renders task view dialog, clickable stat cards, and interactive tag chips', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->pending()->create([
        'title' => 'Inspectable Task',
        'tag' => 'Backend',
    ]);

    $response = $this->actingAs($user)->get(route('tasks.index'));

    $response->assertOk();
    $response->assertSee('id="view-task-modal"', false);
    $response->assertSee('data-task-view="true"', false);
    $response->assertSee('data-stat-filter="Pending"', false);
    $response->assertSee('data-tag-filter="Backend"', false);
});

it('shows clear filters button only when at least one filter is active', function () {
    $user = User::factory()->create();

    Task::factory()->for($user)->pending()->create(['title' => 'Sample Task']);

    $unfiltered = $this->actingAs($user)->get(route('tasks.index'));
    $unfiltered->assertOk();
    expect($unfiltered->getContent())->toMatch('/id="btn-clear-filters"\s+href="[^"]+"\s+class="hidden\s+/');

    $filtered = $this->actingAs($user)->get(route('tasks.index', ['search' => 'Sample']));
    $filtered->assertOk();
    expect($filtered->getContent())->toMatch('/id="btn-clear-filters"\s+href="[^"]+"\s+class="inline-flex\s+/');
});
