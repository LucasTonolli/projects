<?php

use App\Enums\IdeaStatus;
use App\Models\Idea;
use App\Models\User;

test('discarding an open idea records the reason', function (Closure $makeIdea) {
    $idea = $makeIdea();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->post(route('ideas.discard.store', $idea), ['discard_reason' => 'O custo não compensa agora.']);

    $response->assertRedirect(route('ideas.index'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Ideia descartada.']);
    expect($idea->fresh())
        ->status->toBe(IdeaStatus::Discarded)
        ->discard_reason->toBe('O custo não compensa agora.');
})->with([
    'from inbox' => [fn () => Idea::factory()->inbox()->create()],
    'from stored' => [fn () => Idea::factory()->stored()->create()],
]);

test('discarding requires a reason', function () {
    $idea = Idea::factory()->inbox()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->post(route('ideas.discard.store', $idea), ['discard_reason' => '']);

    $response->assertRedirect(route('ideas.index'))
        ->assertSessionHasErrors(['discard_reason' => 'Informe o motivo do descarte.']);
    expect($idea->fresh()->status)->toBe(IdeaStatus::Inbox);
});

test('discarding a promoted idea returns with an error toast', function () {
    $idea = Idea::factory()->promoted()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->post(route('ideas.discard.store', $idea), ['discard_reason' => 'Motivo']);

    $response->assertRedirect(route('ideas.index'))
        ->assertInertiaFlash('toast.type', 'error');
    expect($idea->fresh()->status)->toBe(IdeaStatus::Promoted);
});
