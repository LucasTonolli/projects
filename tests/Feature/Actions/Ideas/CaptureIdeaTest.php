<?php

use App\Actions\Ideas\CaptureIdea;
use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Models\Idea;
use App\Models\Tag;
use Illuminate\Validation\ValidationException;

it('creates an inbox idea with only a title', function () {
    $idea = app(CaptureIdea::class)->handle(['title' => 'Testar Pix no ambiente de staging']);

    expect($idea->fresh())
        ->title->toBe('Testar Pix no ambiente de staging')
        ->status->toBe(IdeaStatus::Inbox)
        ->summary->toBeNull()
        ->excitement->toBeNull();
    expect($idea->activities()->pluck('type')->all())->toBe([ActivityType::IdeaCaptured]);
});

it('attaches the given tags', function () {
    $tag = Tag::factory()->create();

    $idea = app(CaptureIdea::class)->handle(['title' => 'Kit de blocos', 'tag_ids' => [$tag->id]]);

    expect($idea->tags()->pluck('tags.id')->all())->toBe([$tag->id]);
});

it('rejects an idea without a title', function (?string $title) {
    expect(fn () => app(CaptureIdea::class)->handle(['title' => $title]))
        ->toThrow(ValidationException::class, 'O título é obrigatório.');

    expect(Idea::count())->toBe(0);
})->with([
    'null' => [null],
    'empty' => [''],
    'only spaces' => ['   '],
]);

it('rejects an excitement outside 1 to 3', function (int $excitement) {
    expect(fn () => app(CaptureIdea::class)->handle(['title' => 'Ideia', 'excitement' => $excitement]))
        ->toThrow(ValidationException::class, 'A empolgação deve ser de 1 a 3.');

    expect(Idea::count())->toBe(0);
})->with([
    'below' => [0],
    'above' => [4],
]);
