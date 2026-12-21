<?php

use App\Enums\IdeaStatus;
use App\Models\Idea;
use App\Models\User;

test('storing an inbox idea moves it to the stored ideas', function () {
    $idea = Idea::factory()->inbox()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->post(route('ideas.storage.store', $idea));

    $response->assertRedirect(route('ideas.index'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Ideia guardada.']);
    expect($idea->fresh()->status)->toBe(IdeaStatus::Stored);
});

test('storing an idea that is not in the inbox returns with an error toast', function () {
    $idea = Idea::factory()->discarded()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->post(route('ideas.storage.store', $idea));

    $response->assertRedirect(route('ideas.index'))
        ->assertInertiaFlash('toast', ['type' => 'error', 'message' => 'Só uma ideia da caixa de entrada pode ser guardada.']);
    expect($idea->fresh()->status)->toBe(IdeaStatus::Discarded);
});
