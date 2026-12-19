<?php

use App\Actions\Projects\AbandonProject;
use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use Illuminate\Validation\ValidationException;

it('abandons an active or paused project with the learning and the end date', function (string $state) {
    $this->freezeTime();
    $project = Project::factory()->{$state}()->create();

    app(AbandonProject::class)->handle($project, 'Um padrão de blocos resolve mais casos.');

    expect($project->fresh())
        ->status->toBe(ProjectStatus::Abandoned)
        ->learning->toBe('Um padrão de blocos resolve mais casos.')
        ->ended_at->toDateTimeString()->toBe(now()->toDateTimeString());
    expect($project->activities()->pluck('type')->all())->toBe([ActivityType::ProjectAbandoned]);
})->with(['active', 'paused']);

it('requires the learning', function () {
    $project = Project::factory()->paused()->create();

    expect(fn () => app(AbandonProject::class)->handle($project, ''))
        ->toThrow(ValidationException::class, 'Conte o que você aprendeu.');

    expect($project->fresh())
        ->status->toBe(ProjectStatus::Paused)
        ->ended_at->toBeNull();
});

it('rejects abandoning a project that already ended', function (string $state) {
    $project = Project::factory()->{$state}()->create();

    expect(fn () => app(AbandonProject::class)->handle($project, 'Aprendi.'))->toThrow(InvalidTransitionException::class);

    expect($project->fresh()->status->value)->toBe($project->status->value);
})->with(['completed', 'abandoned']);
