<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state: an open review.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'started_at' => now(),
            'completed_at' => null,
        ];
    }

    /**
     * @param  array{stored?: int, discarded?: int, promoted?: int}  $ideas
     */
    public function completed(array $ideas = []): static
    {
        return $this->state(fn (): array => [
            'completed_at' => now(),
            'ideas_stored' => $ideas['stored'] ?? 0,
            'ideas_discarded' => $ideas['discarded'] ?? 0,
            'ideas_promoted' => $ideas['promoted'] ?? 0,
        ]);
    }
}
