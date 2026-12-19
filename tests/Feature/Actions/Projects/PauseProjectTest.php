<?php

use App\Actions\Projects\PauseProject;
use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use Illuminate\Validation\ValidationException;

it('pauses an active project with a one-line reason', function () {
    $project = Project::factory()->active()->create();

    app(PauseProject::class)->handle($project, 'Esperando retorno do cliente.');

    expect($project->fresh())
        ->status->toBe(ProjectStatus::Paused)
        ->pause_reason->toBe('Esperando retorno do cliente.');
    expect($project->activities()->get())
        ->toHaveCount(1)
        ->first()->type->toBe(ActivityType::ProjectPaused)
        ->first()->description->toBe('Esperando retorno do cliente.');
});

it('rejects an invalid pause reason', function (?string $reason, string $message) {
    $project = Project::factory()->active()->create();

    expect(fn () => app(PauseProject::class)->handle($project, $reason))
        ->toThrow(ValidationException::class, $message);

    expect($project->fresh()->status)->toBe(ProjectStatus::Active);
})->with([
    'missing' => [null, 'Informe o motivo da pausa.'],
    'empty' => ['', 'Informe o motivo da pausa.'],
    'more than one line' => ["Primeira linha\nSegunda linha", 'O motivo da pausa deve ter uma linha só.'],
    'longer than 255 characters' => [str_repeat('a', 256), 'O motivo da pausa deve ter no máximo 255 caracteres.'],
]);

it('only pauses active projects', function (string $state) {
    $project = Project::factory()->{$state}()->create();

    expect(fn () => app(PauseProject::class)->handle($project, 'Motivo'))->toThrow(InvalidTransitionException::class);

    expect($project->fresh()->status->value)->toBe($project->status->value);
})->with(['paused', 'completed', 'abandoned']);
