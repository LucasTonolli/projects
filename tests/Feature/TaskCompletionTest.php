<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('completing the next step marks it done and advances to the following task', function () {
    $project = Project::factory()->active()->create();
    [$first, $second] = Task::factory()->for($project)
        ->sequence(['position' => 1], ['position' => 2])
        ->count(2)
        ->create();
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('dashboard'))
        ->post(route('tasks.complete', $first));

    $response->assertRedirect(route('dashboard'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Tarefa concluída.']);
    expect($first->fresh())
        ->done->toBeTrue()
        ->done_at->not->toBeNull();
    $this->actingAs($user)->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
        ->where('activeProject.nextTask.id', $second->id)
        ->where('activeProject.progress', ['done' => 1, 'total' => 2])
    );
});

test('completing a missing task returns 404', function () {
    $response = $this->actingAs(User::factory()->create())->post(route('tasks.complete', 999));

    $response->assertNotFound();
});

test('guests cannot complete tasks', function () {
    $task = Task::factory()->create();

    $response = $this->post(route('tasks.complete', $task));

    $response->assertRedirect(route('login'));
    expect($task->fresh()->done)->toBeFalse();
});
