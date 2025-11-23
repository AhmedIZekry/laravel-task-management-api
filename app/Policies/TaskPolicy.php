<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Role;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any task models.
     *
     * Managers and regular users can list tasks.
     *
     * @param  User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [Role::Manager, Role::User], true);
    }

    /**
     * Determine whether the user can view the given task.
     *
     * Managers can view all tasks.
     * Regular users can only view tasks assigned to them.
     *
     * @param  User  $user
     * @param  Task  $task
     * @return bool
     */
    public function view(User $user, Task $task): bool
    {
        if ($user->role === Role::Manager) {
            return true;
        }

        return $user->id === $task->assignee_id;
    }

    /**
     * Determine whether the user can create tasks.
     *
     * Only managers can create new tasks.
     *
     * @param  User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->role === Role::Manager;
    }

    /**
     * Determine whether the user can update the given task.
     *
     * Only managers can update task details.
     *
     * @param  User  $user
     * @param  Task  $task
     * @return bool
     */
    public function update(User $user, Task $task): bool
    {
        return $user->role === Role::Manager;
    }

    /**
     * Determine whether the user can update the status of the given task.
     *
     * Managers can update any task status.
     * Regular users can only update the status of tasks assigned to them.
     *
     * @param  User  $user
     * @param  Task  $task
     * @return bool
     */
    public function updateStatus(User $user, Task $task): bool
    {
        if ($user->role === Role::Manager) {
            return true;
        }

        return $user->id === $task->assignee_id;
    }

    /**
     * Determine whether the user can manage dependencies for the given task.
     *
     * Only managers may attach or detach task dependencies.
     *
     * @param  User  $user
     * @param  Task  $task
     * @return bool
     */
    public function manageDependencies(User $user, Task $task): bool
    {
        return $user->role === Role::Manager;
    }

    /**
     * Determine whether the user can delete the given task.
     *
     * Deleting tasks is currently disabled for all users.
     *
     * @param  User  $user
     * @param  Task  $task
     * @return bool
     */
    public function delete(User $user, Task $task): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the given task.
     *
     * Restore is currently disabled for all users.
     *
     * @param  User  $user
     * @param  Task  $task
     * @return bool
     */
    public function restore(User $user, Task $task): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the given task.
     *
     * Force delete is currently disabled for all users.
     *
     * @param  User  $user
     * @param  Task  $task
     * @return bool
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return false;
    }
}
