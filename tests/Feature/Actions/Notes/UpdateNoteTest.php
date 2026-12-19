<?php

use App\Actions\Notes\UpdateNote;
use App\Enums\ActivityType;
use App\Enums\NoteType;
use App\Models\Note;
use App\Models\Tag;

it('updates the note and records it on its owner', function () {
    $note = Note::factory()->create(['type' => NoteType::Journal]);
    $tag = Tag::factory()->create();

    app(UpdateNote::class)->handle($note, [
        'title' => 'Decisões do checkout',
        'content' => '## Validação',
        'type' => 'decision',
        'tag_ids' => [$tag->id],
    ]);

    expect($note->fresh())
        ->title->toBe('Decisões do checkout')
        ->content->toBe('## Validação')
        ->type->toBe(NoteType::Decision);
    expect($note->tags()->pluck('tags.id')->all())->toBe([$tag->id]);
    expect($note->notable->activities()->pluck('type')->all())->toBe([ActivityType::NoteUpdated]);
});

it('keeps the tags when none are given', function () {
    $tag = Tag::factory()->create();
    $note = Note::factory()->hasAttached($tag)->create();

    app(UpdateNote::class)->handle($note, ['title' => 'Novo título', 'content' => 'Texto', 'type' => 'spec']);

    expect($note->tags()->pluck('tags.id')->all())->toBe([$tag->id]);
});
