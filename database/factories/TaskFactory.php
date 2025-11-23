<?php

namespace Database\Factories;

use App\Models\User;
use App\Status;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Fields:
     * - title       : short sentence
     * - description : paragraph
     * - status      : random Status enum case
     * - due_date    : random date in a small range
     * - assignee_id : random existing user id
     * - user_id     : random existing user id (creator)
     *
     * Make sure there are users in the database before
     * running this factory (DatabaseSeeder takes care of that).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'       => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            // store a random enum case; Status is cast on the Task model
            'status'      =>Status::Pending,
            'due_date'    => $this->faker->dateTimeBetween('-1 week', '+1 week'),
            'assignee_id' => User::inRandomOrder()->value('id'),
            'user_id'     => User::inRandomOrder()->value('id'),
        ];
    }
}
