<?php

use App\Actions\Ideas\StoreIdea;
use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Idea;

it('stores an inbox idea and starts the stored clock', function () {
    $this->travelTo('2026-12-19 10:00:00');
    $idea = Idea::factory()->inbox()->create();

    app(StoreIdea::class)->handle($idea);

    expect($idea->fresh())
        ->status->toBe(IdeaStatus::Stored)
        ->stored_at->toDateTimeString()->toBe('2026-12-19 10:00:00');
    expect($idea->activities()->pluck('type')->all())->toBe([ActivityType::IdeaStored]);
});

it('rejects storing an idea that is not in the inbox', function (Closure $makeIdea) {
    $idea = $makeIdea();
    $statusBefore = $idea->status;

    expect(fn () => app(StoreIdea::class)->handle($idea))->toThrow(InvalidTransitionException::class);

    expect($idea->fresh()->status)->toBe($statusBefore);
    expect($idea->activities()->count())->toBe(0);
})->with([
    'stored' => [fn () => Idea::factory()->stored()->create()],
    'discarded' => [fn () => Idea::factory()->discarded()->create()],
    'promoted' => [fn () => Idea::factory()->promoted()->create()],
]);
