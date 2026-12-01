<?php

namespace Database\Seeders;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Seed sample tasks
     */
    public function run(): void
    {
        $user = User::query()->where('email', 'alex@taskmanager.app')->first()
            ?? User::factory()->create([
                'name' => 'Alex Kim',
                'email' => 'alex@taskmanager.app',
            ]);

        if ($user->tasks()->exists()) {
            return;
        }

        $samples = [
            ['Set up Laravel project skeleton and environment config', 'Initialize repository, configure .env for MySQL connection, and verify Artisan CLI.', TaskStatus::Completed],
            ['Create tasks database migration with status enum', 'Include id, title (string 255), nullable text description, status enum, and timestamps.', TaskStatus::Completed],
            ['Implement Eloquent Task model and fillable attributes', 'Define mass-assignable fields and default Pending status attribute on model creation.', TaskStatus::Completed],
            ['Seed database with realistic sample tasks', 'Build TaskSeeder using factory states for Pending, In Progress, and Completed.', TaskStatus::Completed],
            ['Build TaskController index action with search and filter', 'Support query string parameters for search keyword, status filter, and 10-per-page pagination.', TaskStatus::InProgress],
            ['Create StoreTaskRequest form validation class', 'Enforce required title max 255 characters, optional description, and valid status rule.', TaskStatus::InProgress],
            ['Design Blade layout with clean SaaS navbar', 'Establish shared header, responsive container, and flash message alert component.', TaskStatus::Completed],
            ['Implement Create Task dialog with validation feedback', 'Add old() input preservation, inline @error directives, and default Pending selection.', TaskStatus::InProgress],
            ['Implement Edit Task dialog with PUT method spoofing', 'Prepopulate existing task fields and route submission to tasks.update.', TaskStatus::Pending],
            ['Add native dialog delete confirmation modal', 'Wire row delete button to modal form action with CSRF token and DELETE method.', TaskStatus::Pending],
            ['Preserve query string filters across pagination links', 'Use Laravel withQueryString() on the paginator instance so active filters persist.', TaskStatus::InProgress],
            ['Style status badges for Pending, In Progress, and Completed', 'Ensure accessible contrast ratios for amber, blue, and green status pills.', TaskStatus::Completed],
            ['Write Pest feature tests for task CRUD endpoints', 'Cover index filtering, store validation errors, update persistence, and delete redirect.', TaskStatus::Pending],
            ['Handle empty state when no tasks exist in database', 'Display helpful onboarding message with direct trigger to Create Task modal.', TaskStatus::InProgress],
            ['Handle empty state when search returns zero matches', 'Provide a Clear Filters link to reset search and status query parameters.', TaskStatus::Pending],
            ['Verify responsive table scrolling on mobile viewports', 'Test table wrapper and stacked toolbar controls at 375px width.', TaskStatus::InProgress],
            ['Audit keyboard focus states and ARIA labels', 'Confirm icon-only edit and delete buttons have descriptive aria-label attributes.', TaskStatus::Pending],
            ['Prepare documentation for step-by-step review', 'Document PHP version, migrations, seeder commands, and architecture choices.', TaskStatus::Pending],
        ];

        $baseTime = now()->subDays(count($samples));

        foreach ($samples as $index => [$title, $description, $status]) {
            $timestamp = $baseTime->copy()->addDays($index);

            Task::factory()->create([
                'user_id' => $user->id,
                'title' => $title,
                'description' => $description,
                'status' => $status,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }
}
