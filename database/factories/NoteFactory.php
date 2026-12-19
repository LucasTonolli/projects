<?php

namespace Database\Factories;

use App\Enums\NoteType;
use App\Models\Note;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Note>
 */
class NoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'notable_type' => 'project',
            'notable_id' => Project::factory(),
            'title' => rtrim(fake()->sentence(3), '.'),
            'content' => fake()->paragraph(),
            'type' => fake()->randomElement(NoteType::cases()),
        ];
    }
}
