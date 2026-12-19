<?php

use App\Actions\Ideas\DiscardIdea;
use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Idea;
use Illuminate\Validation\ValidationException;

it('discards an open idea with a reason', function (Closure $makeIdea) {
    $idea = $makeIdea();

    app(DiscardIdea::class)->handle($idea, 'O custo não compensa agora.');

    expect($idea->fresh())
        ->status->toBe(IdeaStatus::Discarded)
        ->discard_reason->toBe('O custo não compensa agora.');
    expect($idea->activities()->pluck('type')->all())->toBe([ActivityType::IdeaDiscarded]);
})->with([
    'from inbox' => [fn () => Idea::factory()->inbox()->create()],
    'from stored' => [fn () => Idea::factory()->stored()->create()],
]);

it('requires a discard reason', function (?string $reason) {
    $idea = Idea::factory()->inbox()->create();

    expect(fn () => app(DiscardIdea::class)->handle($idea, $reason))
        ->toThrow(ValidationException::class, 'Informe o motivo do descarte.');

    expect($idea->fresh()->status)->toBe(IdeaStatus::Inbox);
})->with([
    'null' => [null],
    'empty' => [''],
]);

it('rejects discarding an idea that was already decided', function (Closure $makeIdea) {
    $idea = $makeIdea();
    $statusBefore = $idea->status;

    expect(fn () => app(DiscardIdea::class)->handle($idea, 'Motivo'))->toThrow(InvalidTransitionException::class);

    expect($idea->fresh()->status)->toBe($statusBefore);
})->with([
    'discarded' => [fn () => Idea::factory()->discarded()->create()],
    'promoted' => [fn () => Idea::factory()->promoted()->create()],
]);
