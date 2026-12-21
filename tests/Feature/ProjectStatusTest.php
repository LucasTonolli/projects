<?php

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;

test('pausing the active project records the reason', function () {
    $project = Project::factory()->active()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.pause', $project), ['pause_reason' => 'Esperando o cliente.']);

    $response->assertRedirect(route('projects.show', $project))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Projeto pausado.']);
    expect($project->fresh())
        ->status->toBe(ProjectStatus::Paused)
        ->pause_reason->toBe('Esperando o cliente.');
});

test('pausing requires a one-line reason', function (string $reason, string $message) {
    $project = Project::factory()->active()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.pause', $project), ['pause_reason' => $reason]);

    $response->assertSessionHasErrors(['pause_reason' => $message]);
    expect($project->fresh()->status)->toBe(ProjectStatus::Active);
})->with([
    'missing' => ['', 'Informe o motivo da pausa.'],
    'multiline' => ["Primeira linha\nSegunda linha", 'O motivo da pausa deve ter uma linha só.'],
]);

test('pausing a project that is not active returns with an error toast', function () {
    $project = Project::factory()->paused()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.pause', $project), ['pause_reason' => 'Motivo']);

    $response->assertRedirect(route('projects.show', $project))
        ->assertInertiaFlash('toast.type', 'error');
});

test('resuming a paused project with no active one activates it', function () {
    $project = Project::factory()->paused()->create(['title' => 'Portfólio']);

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.resume', $project));

    $response->assertRedirect(route('projects.show', $project))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Projeto «Portfólio» retomado.']);
    expect($project->fresh())
        ->status->toBe(ProjectStatus::Active)
        ->pause_reason->toBeNull();
});

test('resuming with an active project swaps places', function (?string $reason, string $expectedReason) {
    $active = Project::factory()->active()->create(['title' => 'Refazer o checkout']);
    $project = Project::factory()->paused()->create(['title' => 'Portfólio']);

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.resume', $project), ['pause_reason' => $reason]);

    $response->assertInertiaFlash('toast', [
        'type' => 'success',
        'message' => 'Projeto «Portfólio» retomado. «Refazer o checkout» foi pausado.',
    ]);
    expect($project->fresh()->status)->toBe(ProjectStatus::Active);
    expect($active->fresh())
        ->status->toBe(ProjectStatus::Paused)
        ->pause_reason->toBe($expectedReason);
})->with([
    'default reason' => [null, 'Pausado para ativar «Portfólio».'],
    'given reason' => ['Cliente pediu prioridade.', 'Cliente pediu prioridade.'],
]);

test('resuming a project that is not paused returns with an error toast', function () {
    $project = Project::factory()->completed()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.resume', $project));

    $response->assertInertiaFlash('toast.type', 'error');
    expect($project->fresh()->status)->toBe(ProjectStatus::Completed);
});

test('closing a project archives it with the learning and goes to the arquivo', function (string $outcome, Closure $makeProject, string $message) {
    $project = $makeProject();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.close', $project), ['outcome' => $outcome, 'learning' => 'Validar antes com o cliente.']);

    $response->assertRedirect(route('archive.index'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => $message]);
    expect($project->fresh())
        ->status->toBe(ProjectStatus::from($outcome))
        ->learning->toBe('Validar antes com o cliente.')
        ->ended_at->not->toBeNull();
})->with([
    'completed' => ['completed', fn () => Project::factory()->active()->create(['title' => 'Checkout']), 'Projeto «Checkout» concluído e arquivado.'],
    'abandoned while active' => ['abandoned', fn () => Project::factory()->active()->create(['title' => 'Checkout']), 'Projeto «Checkout» abandonado e arquivado.'],
    'abandoned while paused' => ['abandoned', fn () => Project::factory()->paused()->create(['title' => 'Checkout']), 'Projeto «Checkout» abandonado e arquivado.'],
]);

test('closing requires an outcome and the learning', function () {
    $project = Project::factory()->active()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.close', $project), ['outcome' => 'paused', 'learning' => '']);

    $response->assertRedirect(route('projects.show', $project))
        ->assertSessionHasErrors([
            'outcome' => 'Desfecho inválido.',
            'learning' => 'Conte o que você aprendeu.',
        ]);
    expect($project->fresh()->status)->toBe(ProjectStatus::Active);
});

test('completing a paused project returns with an error toast', function () {
    $project = Project::factory()->paused()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.close', $project), ['outcome' => 'completed', 'learning' => 'Algo']);

    $response->assertRedirect(route('projects.show', $project))
        ->assertInertiaFlash('toast.type', 'error');
    expect($project->fresh()->status)->toBe(ProjectStatus::Paused);
});
