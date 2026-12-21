<?php

use App\Models\Activity;
use App\Models\Idea;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('the dashboard renders the active project with health, next step and progress', function () {
    $this->travelTo('2026-12-19 18:00:00');
    $project = Project::factory()->active()->create([
        'title' => 'Refazer o checkout',
        'goal' => 'Reduzir etapas da compra.',
    ]);
    Task::factory()->for($project)->sequence(
        ['title' => 'Revisar o fluxo atual de compra', 'position' => 1, 'done' => true],
        ['title' => 'Mapear os campos obrigatórios', 'position' => 2],
        ['title' => 'Redesenhar o formulário de endereço', 'position' => 3],
    )->count(3)->create();
    $nextTask = $project->tasks()->where('position', 2)->sole();
    Activity::factory()->for($project, 'subject')->create(['created_at' => '2026-12-18 16:20:00']);

    $response = $this->actingAs(User::factory()->create())->get(route('dashboard'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Dashboard/Index')
        ->where('activeProject', [
            'id' => $project->id,
            'title' => 'Refazer o checkout',
            'goal' => 'Reduzir etapas da compra.',
            'health' => 'on_track',
            'nextTask' => ['id' => $nextTask->id, 'title' => 'Mapear os campos obrigatórios'],
            'progress' => ['done' => 1, 'total' => 3],
        ])
        ->where('pausedProjects', [])
    );
});

test('the dashboard lists every paused project, most recently changed first', function () {
    $older = Project::factory()->paused()->create(['title' => 'Revisar portfólio', 'updated_at' => now()->subDays(5)]);
    $newer = Project::factory()->paused()->create(['title' => 'Organizar snippets Laravel', 'updated_at' => now()->subDay()]);
    Project::factory()->completed()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('dashboard'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('pausedProjects', [
            ['id' => $newer->id, 'title' => 'Organizar snippets Laravel'],
            ['id' => $older->id, 'title' => 'Revisar portfólio'],
        ])
    );
});

test('the dashboard has no active project when none is active', function () {
    Project::factory()->paused()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('dashboard'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Dashboard/Index')
        ->where('activeProject', null)
        ->has('pausedProjects', 1)
    );
});

test('the active project has no next step when every task is done', function () {
    $project = Project::factory()->active()->has(Task::factory()->done())->create();

    $response = $this->actingAs(User::factory()->create())->get(route('dashboard'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('activeProject.id', $project->id)
        ->where('activeProject.nextTask', null)
        ->where('activeProject.health', 'no_next_step')
        ->where('activeProject.progress', ['done' => 1, 'total' => 1])
    );
});

test('the inbox count only counts ideas waiting in the inbox', function () {
    Idea::factory()->inbox()->count(2)->create();
    Idea::factory()->stored()->create();
    Idea::factory()->discarded()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('dashboard'));

    $response->assertInertia(fn (Assert $page) => $page->where('inboxCount', 2));
});
