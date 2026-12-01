<?php

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'title', 'description', 'status', 'priority', 'tag'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    use SoftDeletes;

    /**
     * Default model attributes for unsaved instances.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => TaskStatus::Pending->value,
        'priority' => TaskPriority::Medium->value,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            'priority' => TaskPriority::class,
        ];
    }

    /**
     * Get the user that owns the task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Filter tasks matching a keyword in title or description.
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        $keyword = trim((string) $term);

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($keyword): void {
            $subQuery->where('title', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%");
        });
    }

    /**
     * Filter tasks by a specific status value when provided.
     */
    #[Scope]
    protected function withStatus(Builder $query, ?string $status): Builder
    {
        $resolved = TaskStatus::tryFrom((string) $status);

        if ($resolved === null) {
            return $query;
        }

        return $query->where('status', $resolved->value);
    }

    /**
     * Filter tasks by a specific priority value when provided.
     */
    #[Scope]
    protected function withPriority(Builder $query, ?string $priority): Builder
    {
        $resolved = TaskPriority::tryFrom((string) $priority);

        if ($resolved === null) {
            return $query;
        }

        return $query->where('priority', $resolved->value);
    }

    /**
     * Filter tasks by tag name when provided.
     */
    #[Scope]
    protected function withTag(Builder $query, ?string $tag): Builder
    {
        $normalized = trim((string) $tag);

        if ($normalized === '') {
            return $query;
        }

        return $query->where('tag', $normalized);
    }

    /**
     * Sort tasks by priority rank (High, Medium, Low) then newest first.
     */
    #[Scope]
    protected function orderedByPriority(Builder $query): Builder
    {
        return $query
            ->orderByRaw("CASE priority WHEN 'High' THEN 1 WHEN 'Medium' THEN 2 ELSE 3 END")
            ->latest('created_at')
            ->latest('id');
    }
}
