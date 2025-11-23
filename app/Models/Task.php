<?php

namespace App\Models;

use App\Role;
use App\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Task model representing a single business task.
 */
class Task extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'assignee_id',
        'due_date',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string|class-string>
     */
    protected $casts = [
        'status'   => Status::class,
        'due_date' => 'date',
    ];

    /**
     * Get the user that created this task.
     *
     * @return BelongsTo<User, Task>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user that is assigned to this task.
     *
     * @return BelongsTo<User, Task>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Get the tasks that this task depends on.
     *
     * @return BelongsToMany<Task>
     */
    public function dependencies(): BelongsToMany
    {
        return $this->belongsToMany(
            Task::class,
            'task_dependencies',
            'task_id',
            'depends_on_task_id'
        );
    }

    /**
     * Get the tasks that depend on this task.
     *
     * @return BelongsToMany<Task>
     */
    public function dependent(): BelongsToMany
    {
        return $this->belongsToMany(
            Task::class,
            'task_dependencies',
            'depends_on_task_id',
            'task_id'
        );
    }

    /**
     * Check if the task is currently completed.
     *
     * @return bool
     */
    public function isCompleted(): bool
    {
        return $this->status === Status::Complete;
    }

    /**
     * Check if the task can be marked as completed.
     *
     * A task can be completed only if all its dependencies
     * are already completed.
     *
     * @return bool
     */
    public function canBeCompleted(): bool
    {
//        return $this->dependencies->every(
//            fn (Task $task) => $task->isCompleted()
//        );
        return ! $this->dependencies()
            ->where('status', '!=', 'complete')
            ->exists();
    }

    /**
     * Scope a query to always eager load the main relationships.
     *
     * @param  Builder<Task>  $query
     * @return Builder<Task>
     */
    public function scopeWithRelations(Builder $query): Builder
    {
        return $query->with(['assignee', 'dependencies']);
    }

    /**
     * Scope a query to tasks visible for the given user.
     *
     * Managers see all tasks.
     * Regular users see only tasks assigned to them.
     *
     * @param  Builder<Task>  $query
     * @param  User           $user
     * @return Builder<Task>
     */
    public function scopeVisibleFor(Builder $query, User $user): Builder
    {
        if ($user->role === Role::User) {
            return $query->where('assignee_id', $user->id);
        }

        return $query;
    }

    /**
     * Apply common filters to the task list.
     *
     * Supported filters:
     *  - status
     *  - assignee_id
     *  - due_date (exact date)
     *
     * @param  Builder<Task>         $query
     * @param  array<string, mixed>  $filters
     * @return Builder<Task>
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(
                $filters['status'] ?? null,
                function (Builder $query, string $status): void {
                    $query->where('status', $status);
                }
            )
            ->when(
                $filters['assignee_id'] ?? null,
                function (Builder $query, string $assignee): void {
                    $query->where('assignee_id', $assignee);
                }
            )
            ->when(
                $filters['due_date'] ?? null,
                function (Builder $query, string $dueDate): void {
                    $query->whereDate('due_date', $dueDate);
                }
            );
    }
}
