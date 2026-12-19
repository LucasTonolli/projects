<?php

use App\Actions\Projects\ResumeProject;
use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\ActiveProjectLimitReachedException;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;

it('resumes a paused project when there is no active one', function () {
    $project = Project::factory()->paused()->create();

    app(ResumeProject::class)->handle($project);

    expect($project->fresh())
        ->status->toBe(ProjectStatus::Active)
        ->pause_reason->toBeNull();
    expect($project->activities()->pluck('type')->all())->toBe([ActivityType::ProjectResumed]);
});

it('swaps places with the active project', function () {
    $current = Project::factory()->active()->create();
    $paused = Project::factory()->paused()->create(['title' => 'Revisar portfólio']);

    app(ResumeProject::class)->handle($paused);

    expect($paused->fresh()->status)->toBe(ProjectStatus::Active);
    expect($current->fresh())
        ->status->toBe(ProjectStatus::Paused)
        ->pause_reason->toBe('Pausado para ativar «Revisar portfólio».');
    expect(Project::query()->active()->count())->toBe(1);
});

it('records the given reason on the project it pauses', function () {
    $current = Project::factory()->active()->create();
    $paused = Project::factory()->paused()->create();

    app(ResumeProject::class)->handle($paused, replacingPauseReason: 'Voltando ao portfólio.');

    expect($current->fresh()->pause_reason)->toBe('Voltando ao portfólio.');
});

it('resumes without pausing anything while under the configured limit', function () {
    config(['hub.max_active_projects' => 2]);
    $current = Project::factory()->active()->create();
    $paused = Project::factory()->paused()->create();

    app(ResumeProject::class)->handle($paused);

    expect($current->fresh()->status)->toBe(ProjectStatus::Active);
    expect($paused->fresh()->status)->toBe(ProjectStatus::Active);
});

it('requires choosing which project to pause when the limit is above one', function () {
    config(['hub.max_active_projects' => 2]);
    Project::factory()->active()->count(2)->create();
    $paused = Project::factory()->paused()->create();

    expect(fn () => app(ResumeProject::class)->handle($paused))->toThrow(ActiveProjectLimitReachedException::class);

    expect($paused->fresh()->status)->toBe(ProjectStatus::Paused);
    expect(Project::query()->active()->count())->toBe(2);
});

it('only resumes paused projects', function (string $state) {
    $project = Project::factory()->{$state}()->create();

    expect(fn () => app(ResumeProject::class)->handle($project))->toThrow(InvalidTransitionException::class);

    expect($project->fresh()->status->value)->toBe($project->status->value);
})->with(['active', 'completed', 'abandoned']);
