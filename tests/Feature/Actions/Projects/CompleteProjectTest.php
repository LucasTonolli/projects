<?php

use App\Actions\Projects\CompleteProject;
use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use Illuminate\Validation\ValidationException;

it('completes an active project with the learning and the end date', function () {
    $this->travelTo('2026-11-26 18:00:00');
    $project = Project::factory()->active()->create(['started_at' => '2026-11-08 09:30:00']);

    app(CompleteProject::class)->handle($project, 'Testar o rollback cedo tornou o deploy mais previsível.');

    expect($project->fresh())
        ->status->toBe(ProjectStatus::Completed)
        ->learning->toBe('Testar o rollback cedo tornou o deploy mais previsível.')
        ->ended_at->toDateTimeString()->toBe('2026-11-26 18:00:00')
        ->duration_in_days->toBe(18);
    expect($project->activities()->pluck('type')->all())->toBe([ActivityType::ProjectCompleted]);
});

it('requires the learning', function (?string $learning) {
    $project = Project::factory()->active()->create();

    expect(fn () => app(CompleteProject::class)->handle($project, $learning))
        ->toThrow(ValidationException::class, 'Conte o que você aprendeu.');

    expect($project->fresh())
        ->status->toBe(ProjectStatus::Active)
        ->ended_at->toBeNull();
})->with([
    'null' => [null],
    'empty' => [''],
]);

it('only completes active projects', function (string $state) {
    $project = Project::factory()->{$state}()->create();

    expect(fn () => app(CompleteProject::class)->handle($project, 'Aprendi.'))->toThrow(InvalidTransitionException::class);

    expect($project->fresh()->status->value)->toBe($project->status->value);
})->with(['paused', 'completed', 'abandoned']);
