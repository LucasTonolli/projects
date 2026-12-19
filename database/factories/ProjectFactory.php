<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(3), '.'),
            'goal' => fake()->sentence(),
            'done_criteria' => fake()->sentence(),
            'client_name' => null,
            'priority' => 2,
            'target_date' => null,
            'status' => ProjectStatus::Active,
            'started_at' => now()->subDays(10),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (): array => [
            'status' => ProjectStatus::Active,
            'pause_reason' => null,
        ]);
    }

    public function paused(string $reason = 'Outra prioridade no momento.'): static
    {
        return $this->state(fn (): array => [
            'status' => ProjectStatus::Paused,
            'pause_reason' => $reason,
        ]);
    }

    public function completed(int $durationInDays = 10): static
    {
        return $this->state(fn (): array => [
            'status' => ProjectStatus::Completed,
            'started_at' => now()->subDays($durationInDays),
            'ended_at' => now(),
            'learning' => fake()->sentence(),
        ]);
    }

    public function abandoned(int $durationInDays = 10): static
    {
        return $this->state(fn (): array => [
            'status' => ProjectStatus::Abandoned,
            'started_at' => now()->subDays($durationInDays),
            'ended_at' => now(),
            'learning' => fake()->sentence(),
        ]);
    }
}
