<?php

use App\Actions\Tasks\AddTask;
use App\Enums\ActivityType;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Validation\ValidationException;

it('appends the task to the end of the list', function () {
    $project = Project::factory()->active()->create();
    Task::factory()->for($project)->count(2)->sequence(['position' => 1], ['position' => 2])->create();

    $task = app(AddTask::class)->handle($project, 'Testar o fluxo completo no celular');

    expect($task->fresh())
        ->position->toBe(3)
        ->done->toBeFalse();
    expect($project->activities()->get())
        ->toHaveCount(1)
        ->first()->type->toBe(ActivityType::TaskAdded)
        ->first()->description->toBe('Testar o fluxo completo no celular');
});

it('requires a title', function () {
    $project = Project::factory()->active()->create();

    expect(fn () => app(AddTask::class)->handle($project, ''))
        ->toThrow(ValidationException::class, 'O título da tarefa é obrigatório.');

    expect($project->tasks()->count())->toBe(0);
});

it('rejects adding tasks to an ended project', function (string $state) {
    $project = Project::factory()->{$state}()->create();

    expect(fn () => app(AddTask::class)->handle($project, 'Nova tarefa'))->toThrow(InvalidTransitionException::class);

    expect($project->tasks()->count())->toBe(0);
})->with(['completed', 'abandoned']);
