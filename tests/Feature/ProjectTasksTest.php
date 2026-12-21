<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;

test('adding a task appends it to the list', function () {
    $project = Project::factory()->active()->create();
    Task::factory()->for($project)->create(['position' => 1]);

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.tasks.store', $project), ['title' => 'Testar no celular']);

    $response->assertRedirect(route('projects.show', $project))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Tarefa adicionada.']);
    expect($project->tasks()->get()->last())
        ->title->toBe('Testar no celular')
        ->position->toBe(2);
});

test('adding a task requires a title', function () {
    $project = Project::factory()->active()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.tasks.store', $project), ['title' => '']);

    $response->assertSessionHasErrors(['title' => 'O título da tarefa é obrigatório.']);
    expect($project->tasks()->count())->toBe(0);
});

test('adding a task to an archived project returns with an error toast', function () {
    $project = Project::factory()->completed()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->post(route('projects.tasks.store', $project), ['title' => 'Nova']);

    $response->assertInertiaFlash('toast.type', 'error');
    expect($project->tasks()->count())->toBe(0);
});

test('reordering moves the chosen task to the next step', function () {
    $project = Project::factory()->active()->create();
    [$first, $second] = Task::factory()->for($project)
        ->sequence(['position' => 1], ['position' => 2])
        ->count(2)
        ->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->put(route('projects.tasks.order', $project), ['task_ids' => [$second->id, $first->id]]);

    $response->assertRedirect(route('projects.show', $project));
    expect($project->tasks()->pluck('id')->all())->toBe([$second->id, $first->id]);
});

test('reordering rejects a list that does not match the open tasks', function () {
    $project = Project::factory()->active()->create();
    [$first, $second] = Task::factory()->for($project)
        ->sequence(['position' => 1], ['position' => 2])
        ->count(2)
        ->create();
    $foreign = Task::factory()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $project))
        ->put(route('projects.tasks.order', $project), ['task_ids' => [$foreign->id, $first->id]]);

    $response->assertSessionHasErrors(['task_ids' => 'A nova ordem deve conter exatamente as tarefas abertas do projeto.']);
    expect($project->tasks()->pluck('id')->all())->toBe([$first->id, $second->id]);
});

test('reopening a done task puts it back in the open list', function () {
    $task = Task::factory()->done()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $task->project))
        ->post(route('tasks.reopen', $task));

    $response->assertRedirect(route('projects.show', $task->project))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Tarefa reaberta.']);
    expect($task->fresh())
        ->done->toBeFalse()
        ->done_at->toBeNull();
});

test('changing tasks of an archived project returns with an error toast', function (string $route, Closure $makeTask) {
    $task = $makeTask(Project::factory()->abandoned()->create());

    $response = $this->actingAs(User::factory()->create())
        ->from(route('projects.show', $task->project))
        ->post(route($route, $task));

    $response->assertInertiaFlash('toast.type', 'error');
})->with([
    'complete' => ['tasks.complete', fn (Project $project) => Task::factory()->for($project)->create()],
    'reopen' => ['tasks.reopen', fn (Project $project) => Task::factory()->for($project)->done()->create()],
]);
