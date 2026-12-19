<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tag>
 */
class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'color' => 'info',
            'is_fixed' => false,
        ];
    }

    public function fixed(): static
    {
        return $this->state(fn (): array => ['is_fixed' => true]);
    }
}
