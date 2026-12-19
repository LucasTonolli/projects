<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'title' => rtrim(fake()->sentence(4), '.'),
            'position' => 1,
            'done' => false,
            'done_at' => null,
        ];
    }

    public function done(): static
    {
        return $this->state(fn (): array => [
            'done' => true,
            'done_at' => now(),
        ]);
    }
}
