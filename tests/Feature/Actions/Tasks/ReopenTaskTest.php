<?php

use App\Actions\Tasks\ReopenTask;
use App\Enums\ActivityType;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use App\Models\Task;

it('reopens a done task and records it on the project', function () {
    $task = Task::factory()->done()->create();

    app(ReopenTask::class)->handle($task);

    expect($task->fresh())
        ->done->toBeFalse()
        ->done_at->toBeNull();
    expect($task->project->activities()->pluck('type')->all())->toBe([ActivityType::TaskReopened]);
});

it('does not record an activity for a task that is already open', function () {
    $task = Task::factory()->create();

    app(ReopenTask::class)->handle($task);

    expect($task->project->activities()->count())->toBe(0);
});

it('rejects reopening tasks of an ended project', function (string $state) {
    $project = Project::factory()->{$state}()->create();
    $task = Task::factory()->for($project)->done()->create();

    expect(fn () => app(ReopenTask::class)->handle($task))->toThrow(InvalidTransitionException::class);

    expect($task->fresh())->done->toBeTrue();
    expect($project->activities()->count())->toBe(0);
})->with(['completed', 'abandoned']);
