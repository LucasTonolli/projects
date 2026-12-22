<?php

use App\Actions\Ideas\DiscardIdea;
use App\Actions\Ideas\PromoteIdea;
use App\Actions\Ideas\StoreIdea;
use App\Actions\Reviews\CompleteReview;
use App\Enums\PromotionMode;
use App\Exceptions\InvalidTransitionException;
use App\Models\Idea;
use App\Models\Review;

it('stores the ideas decided during the review and closes it', function () {
    $this->travelTo('2026-12-20 09:00:00');
    app(StoreIdea::class)->handle(Idea::factory()->inbox()->create());

    $this->travelTo('2026-12-21 09:00:00');
    $review = Review::factory()->create();
    $this->travel(1)->minute();
    app(StoreIdea::class)->handle(Idea::factory()->inbox()->create());
    app(StoreIdea::class)->handle(Idea::factory()->inbox()->create());
    app(DiscardIdea::class)->handle(Idea::factory()->inbox()->create(), 'Não compensa.');
    $storedThenPromoted = Idea::factory()->inbox()->create();
    app(StoreIdea::class)->handle($storedThenPromoted);
    app(PromoteIdea::class)->handle($storedThenPromoted, [
        'goal' => 'Objetivo',
        'done_criteria' => 'Critério',
        'first_task' => 'Primeira tarefa',
    ], PromotionMode::Activate);

    app(CompleteReview::class)->handle($review);

    expect($review->fresh())
        ->completed_at->toDateTimeString()->toBe('2026-12-21 09:01:00')
        ->ideas_stored->toBe(2)
        ->ideas_discarded->toBe(1)
        ->ideas_promoted->toBe(1);
});

it('keeps the summary fixed after completion', function () {
    $review = Review::factory()->create();
    app(StoreIdea::class)->handle(Idea::factory()->inbox()->create());
    app(CompleteReview::class)->handle($review);

    $this->travel(1)->hour();
    app(StoreIdea::class)->handle(Idea::factory()->inbox()->create());

    expect($review->fresh())
        ->ideas_stored->toBe(1)
        ->reviewedCount()->toBe(1);
});

it('rejects completing a review twice', function () {
    $review = Review::factory()->completed(['stored' => 3])->create();

    expect(fn () => app(CompleteReview::class)->handle($review))->toThrow(InvalidTransitionException::class);

    expect($review->fresh()->ideas_stored)->toBe(3);
});
