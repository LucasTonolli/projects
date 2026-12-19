<?php

namespace Database\Factories;

use App\Enums\IdeaStatus;
use App\Enums\ProjectStatus;
use App\Models\Idea;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Idea>
 */
class IdeaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(4), '.'),
            'summary' => null,
            'excitement' => null,
            'status' => IdeaStatus::Inbox,
        ];
    }

    public function inbox(): static
    {
        return $this->state(fn (): array => [
            'status' => IdeaStatus::Inbox,
            'stored_at' => null,
        ]);
    }

    public function stored(int $daysAgo = 1): static
    {
        return $this->state(fn (): array => [
            'status' => IdeaStatus::Stored,
            'stored_at' => now()->subDays($daysAgo),
        ]);
    }

    public function discarded(string $reason = 'Não faz mais sentido.'): static
    {
        return $this->state(fn (): array => [
            'status' => IdeaStatus::Discarded,
            'discard_reason' => $reason,
        ]);
    }

    /**
     * A promoted idea linked (both ways) to a paused project.
     */
    public function promoted(): static
    {
        return $this->state(fn (): array => [
            'status' => IdeaStatus::Promoted,
        ])->afterCreating(function (Idea $idea): void {
            $project = Project::factory()->create([
                'title' => $idea->title,
                'idea_id' => $idea->id,
                'status' => ProjectStatus::Paused,
            ]);

            $idea->forceFill(['project_id' => $project->id])->save();
        });
    }

    public function excitement(int $level): static
    {
        return $this->state(fn (): array => ['excitement' => $level]);
    }
}
