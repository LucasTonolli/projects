<?php

use App\Actions\Tasks\CompleteTask;
use App\Enums\ActivityType;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use App\Models\Task;

it('marks the task as done and records it on the project', function () {
    $this->travelTo('2026-12-01 16:20:00');
    $task = Task::factory()->create(['title' => 'Revisar o fluxo atual de compra']);

    app(CompleteTask::class)->handle($task);

    expect($task->fresh())
        ->done->toBeTrue()
        ->done_at->toDateTimeString()->toBe('2026-12-01 16:20:00');
    expect($task->project->activities()->get())
        ->toHaveCount(1)
        ->first()->type->toBe(ActivityType::TaskCompleted)
        ->first()->description->toBe('Revisar o fluxo atual de compra');
});

it('does not record a second activity for a task that is already done', function () {
    $task = Task::factory()->done()->create();

    app(CompleteTask::class)->handle($task);

    expect($task->project->activities()->count())->toBe(0);
});

it('rejects completing tasks of an ended project', function (string $state) {
    $project = Project::factory()->{$state}()->create();
    $task = Task::factory()->for($project)->create();

    expect(fn () => app(CompleteTask::class)->handle($task))->toThrow(InvalidTransitionException::class);

    expect($task->fresh())->done->toBeFalse();
    expect($project->activities()->count())->toBe(0);
})->with(['completed', 'abandoned']);
