<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use App\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Main database seeder.
 *
 * Seeds:
 * - A mix of manager and regular users.
 * - A set of tasks assigned to random users.
 * - Random task dependencies between tasks.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Logic:
     * - Create 7 manager users and 48 regular users (total 55).
     * - Create 50 tasks using the TaskFactory.
     * - For each task, randomly attach 0–3 dependencies to tasks
     *   that were created before it (to reduce cycles).
     *
     * @return void
     */
    public function run(): void
    {
        // 1) Create users with roles using the UserFactory states.
        $rolesMethods = array_merge(
            array_fill(0, 7, Role::Manager->value), // "manager"
            array_fill(0, 48, Role::User->value),   // "user"
        );

        shuffle($rolesMethods);

        foreach ($rolesMethods as $method) {
            User::factory()->{$method}()->create();
        }

        // 2) Create tasks.
        $tasks = Task::factory()
            ->count(50)
            ->create();

        // 3) Seed random dependencies between tasks.
        //    Each task can depend on some earlier-created tasks.
        $tasks->each(function (Task $task) use ($tasks): void {
            // Filter possible dependencies to tasks with a lower id
            // to avoid obvious self-dependency and reduce cycles.
            $possibleDeps = $tasks->filter(
                fn (Task $t): bool => $t->id < $task->id
            );

            if ($possibleDeps->isEmpty()) {
                // The very first task(s) will naturally have no dependencies.
                return;
            }

            // Choose a random number of dependencies (0–3).
            $count = random_int(0, 3);

            if ($count === 0) {
                return;
            }

            // Randomly pick that many tasks from the possible dependencies.
            $dependencyIds = $possibleDeps
                ->random(min($count, $possibleDeps->count()))
                ->pluck('id')
                ->all();

            // Attach the dependencies via the relationship on the Task model.
            $task->dependencies()->syncWithoutDetaching($dependencyIds);
        });
    }
}
