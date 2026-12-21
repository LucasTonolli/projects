<?php

use App\Models\Note;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;

test('creating a note on the project saves it with its tags', function () {
    $project = Project::factory()->active()->create();
    $tag = Tag::factory()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.notes.store', $project), [
            'title' => 'Decisão de pagamento',
            'content' => '# Pix primeiro',
            'type' => 'decision',
            'tag_ids' => [$tag->id],
        ]);

    $response->assertRedirect(route('projects.show', $project))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Nota criada.']);
    $note = $project->notes()->sole();
    expect($note)
        ->title->toBe('Decisão de pagamento')
        ->content->toBe('# Pix primeiro');
    expect($note->tags->pluck('id')->all())->toBe([$tag->id]);
});

test('a note requires title, content and a valid type', function () {
    $project = Project::factory()->active()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.notes.store', $project), ['title' => '', 'content' => '', 'type' => 'diary']);

    $response->assertSessionHasErrors([
        'title' => 'O título da nota é obrigatório.',
        'content' => 'O conteúdo da nota é obrigatório.',
        'type' => 'Tipo de nota inválido.',
    ]);
    expect($project->notes()->count())->toBe(0);
});

test('editing a note updates its markdown', function () {
    $project = Project::factory()->completed()->create();
    $note = Note::factory()->create(['notable_id' => $project->id, 'type' => 'spec']);

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->put(route('notes.update', $note), [
            'title' => 'Novo título',
            'content' => 'Novo conteúdo',
            'type' => 'reference',
        ]);

    $response->assertRedirect(route('projects.show', $project))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Nota atualizada.']);
    expect($note->fresh())
        ->title->toBe('Novo título')
        ->content->toBe('Novo conteúdo')
        ->type->value->toBe('reference');
});
