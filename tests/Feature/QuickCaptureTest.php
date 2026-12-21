<?php

use App\Enums\IdeaStatus;
use App\Models\Idea;
use App\Models\User;

test('quick capture saves the idea to the inbox and returns to the same page', function () {
    $response = $this->actingAs(User::factory()->create())
        ->from(route('dashboard'))
        ->post(route('ideas.store'), ['title' => 'Testar Pix no ambiente de staging']);

    $response->assertRedirect(route('dashboard'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Ideia capturada na caixa de entrada.']);
    expect(Idea::sole())
        ->title->toBe('Testar Pix no ambiente de staging')
        ->status->toBe(IdeaStatus::Inbox);
});

test('quick capture requires a title', function (?string $title) {
    $response = $this->actingAs(User::factory()->create())
        ->from(route('dashboard'))
        ->post(route('ideas.store'), ['title' => $title]);

    $response->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors(['title' => 'O título é obrigatório.']);
    expect(Idea::count())->toBe(0);
})->with([
    'null' => [null],
    'empty' => [''],
    'only spaces' => ['   '],
]);

test('guests cannot capture ideas', function () {
    $response = $this->post(route('ideas.store'), ['title' => 'Ideia']);

    $response->assertRedirect(route('login'));
    expect(Idea::count())->toBe(0);
});
