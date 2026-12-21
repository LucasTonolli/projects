<?php

use App\Actions\Tasks\ReorderTasks;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Validation\ValidationException;

it('reorders the open tasks and keeps done tasks in place', function () {
    $project = Project::factory()->active()->create();
    [$done, $first, $second, $third] = Task::factory()->for($project)
        ->sequence(
            ['position' => 1, 'done' => true, 'done_at' => now()],
            ['position' => 2],
            ['position' => 3],
            ['position' => 4],
        )
        ->count(4)
        ->create();

    app(ReorderTasks::class)->handle($project, [$third->id, $first->id, $second->id]);

    expect($project->tasks()->pluck('id')->all())->toBe([$done->id, $third->id, $first->id, $second->id]);
    expect($project->fresh()->nextTask->id)->toBe($third->id);
    expect($project->activities()->count())->toBe(0);
});

it('rejects a list that does not match the open tasks', function (Closure $makeIds) {
    $project = Project::factory()->active()->create();
    [$first, $second] = Task::factory()->for($project)
        ->sequence(['position' => 1], ['position' => 2])
        ->count(2)
        ->create();

    expect(fn () => app(ReorderTasks::class)->handle($project, $makeIds($first, $second)))
        ->toThrow(ValidationException::class);

    expect($project->tasks()->where('done', false)->pluck('id')->all())->toBe([$first->id, $second->id]);
})->with([
    'missing a task' => [fn (Task $first) => [$first->id]],
    'with a task from another project' => [fn (Task $first, Task $second) => [$second->id, $first->id, Task::factory()->create()->id]],
    'with a done task' => [fn (Task $first, Task $second) => [$second->id, $first->id, Task::factory()->for($first->project)->done()->create()->id]],
    'with a repeated task' => [fn (Task $first, Task $second) => [$second->id, $first->id, $first->id]],
]);

it('rejects reordering tasks of an ended project', function (string $state) {
    $project = Project::factory()->{$state}()->create();
    [$first, $second] = Task::factory()->for($project)
        ->sequence(['position' => 1], ['position' => 2])
        ->count(2)
        ->create();

    expect(fn () => app(ReorderTasks::class)->handle($project, [$second->id, $first->id]))
        ->toThrow(InvalidTransitionException::class);

    expect($project->tasks()->pluck('id')->all())->toBe([$first->id, $second->id]);
})->with(['completed', 'abandoned']);
