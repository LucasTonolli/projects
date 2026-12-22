<?php

use App\Actions\Reviews\StartReview;
use App\Models\Review;

it('opens a review starting now', function () {
    $this->freezeTime();

    $review = app(StartReview::class)->handle();

    expect($review->fresh())
        ->started_at->toDateTimeString()->toBe(now()->toDateTimeString())
        ->completed_at->toBeNull();
});

it('resumes the review that is still open', function () {
    $open = Review::factory()->create(['started_at' => now()->subDay()]);
    Review::factory()->completed()->create();

    $review = app(StartReview::class)->handle();

    expect($review->id)->toBe($open->id);
    expect(Review::query()->count())->toBe(2);
});

it('opens a new review after the last one was completed', function () {
    $completed = Review::factory()->completed()->create();

    $review = app(StartReview::class)->handle();

    expect($review->id)->not->toBe($completed->id);
    expect(Review::query()->open()->count())->toBe(1);
});
