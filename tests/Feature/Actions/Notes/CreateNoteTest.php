<?php

use App\Actions\Notes\CreateNote;
use App\Enums\ActivityType;
use App\Enums\NoteType;
use App\Models\Idea;
use App\Models\Note;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Validation\ValidationException;

it('creates a tagged note on a project and records it', function () {
    $project = Project::factory()->active()->create();
    $tag = Tag::factory()->create(['name' => 'checkout-validation']);

    $note = app(CreateNote::class)->handle($project, [
        'title' => 'Decisões do checkout',
        'content' => '- Pedir CPF quando o meio de pagamento exigir.',
        'type' => 'decision',
        'tag_ids' => [$tag->id],
    ]);

    expect($note->fresh())
        ->notable->is($project)->toBeTrue()
        ->type->toBe(NoteType::Decision)
        ->content->toBe('- Pedir CPF quando o meio de pagamento exigir.');
    expect($note->tags()->pluck('name')->all())->toBe(['checkout-validation']);
    expect($project->activities()->pluck('type')->all())->toBe([ActivityType::NoteCreated]);
});

it('creates a note on an idea', function () {
    $idea = Idea::factory()->create();

    app(CreateNote::class)->handle($idea, ['title' => 'Referência', 'content' => 'Link', 'type' => 'reference']);

    expect($idea->notes()->count())->toBe(1);
    expect($idea->activities()->pluck('type')->all())->toBe([ActivityType::NoteCreated]);
});

it('rejects an invalid note', function (string $field, mixed $value, string $message) {
    $project = Project::factory()->create();
    $input = ['title' => 'Nota', 'content' => 'Texto', 'type' => 'journal', $field => $value];

    expect(fn () => app(CreateNote::class)->handle($project, $input))
        ->toThrow(ValidationException::class, $message);

    expect(Note::count())->toBe(0);
})->with([
    'missing title' => ['title', '', 'O título da nota é obrigatório.'],
    'missing content' => ['content', '', 'O conteúdo da nota é obrigatório.'],
    'unknown type' => ['type', 'todo', 'Tipo de nota inválido.'],
]);
