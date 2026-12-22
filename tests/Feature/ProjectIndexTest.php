<?php

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('projects.index'));

    $response->assertRedirect(route('login'));
});

test('the project list renders every project with its summary', function () {
    $this->travelTo('2026-12-19 18:00:00');
    $active = Project::factory()->active()->create([
        'title' => 'Refazer o checkout',
        'goal' => 'Reduzir o abandono no checkout.',
        'client_name' => 'Loja Aurora',
        'target_date' => '2027-01-15',
        'started_at' => '2026-12-01 09:00:00',
    ]);
    Task::factory()->for($active)->done()->create(['position' => 1]);
    $nextStep = Task::factory()->for($active)->create(['position' => 2, 'title' => 'Mapear os campos obrigatórios']);
    Activity::factory()->create(['subject_id' => $active->id, 'created_at' => '2026-12-18 09:00:00']);
    $completed = Project::factory()->completed()->create([
        'started_at' => '2026-11-08 09:00:00',
        'ended_at' => '2026-11-26 17:00:00',
    ]);
    Task::factory()->for($completed)->create(['position' => 1]);
    Activity::factory()->create(['subject_id' => $completed->id, 'type' => ActivityType::ProjectCompleted, 'created_at' => '2026-11-26 17:00:00']);

    $response = $this->actingAs(User::factory()->create())->get(route('projects.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Projects/Index')
        ->where('projects', [
            [
                'id' => $active->id,
                'title' => 'Refazer o checkout',
                'status' => 'active',
                'health' => 'on_track',
                'goal' => 'Reduzir o abandono no checkout.',
                'clientName' => 'Loja Aurora',
                'nextTask' => ['id' => $nextStep->id, 'title' => 'Mapear os campos obrigatórios'],
                'progress' => ['done' => 1, 'total' => 2],
                'targetDate' => '2027-01-15',
                'startedAt' => '2026-12-01T09:00:00+00:00',
                'endedAt' => null,
                'lastActivityAt' => '2026-12-18T09:00:00+00:00',
            ],
            [
                'id' => $completed->id,
                'title' => $completed->title,
                'status' => 'completed',
                'health' => null,
                'goal' => $completed->goal,
                'clientName' => null,
                'nextTask' => null,
                'progress' => ['done' => 0, 'total' => 1],
                'targetDate' => null,
                'startedAt' => '2026-11-08T09:00:00+00:00',
                'endedAt' => '2026-11-26T17:00:00+00:00',
                'lastActivityAt' => '2026-11-26T17:00:00+00:00',
            ],
        ])
        ->where('filters', ['status' => null, 'search' => null])
        ->where('counts', ['all' => 2, 'active' => 1, 'paused' => 0, 'completed' => 1, 'abandoned' => 0])
    );
});

test('the list shows the active project first, then paused, then ended, by latest activity', function () {
    $withActivity = fn (Project $project, string $at) => tap($project, fn () => Activity::factory()->create(['subject_id' => $project->id, 'created_at' => $at]));
    $abandoned = $withActivity(Project::factory()->abandoned()->create(), '2026-12-18 10:00:00');
    $olderPaused = $withActivity(Project::factory()->paused()->create(), '2026-12-01 10:00:00');
    $completed = $withActivity(Project::factory()->completed()->create(), '2026-12-10 10:00:00');
    $newerPaused = $withActivity(Project::factory()->paused()->create(), '2026-12-15 10:00:00');
    $active = $withActivity(Project::factory()->active()->create(), '2026-11-01 10:00:00');

    $response = $this->actingAs(User::factory()->create())->get(route('projects.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('projects', fn ($projects) => collect($projects)->pluck('id')->all() === [
            $active->id, $newerPaused->id, $olderPaused->id, $abandoned->id, $completed->id,
        ])
    );
});

test('the list filters by status and keeps the counts of every status', function (string $status) {
    $projects = [
        'active' => Project::factory()->active()->create(),
        'paused' => Project::factory()->paused()->create(),
        'completed' => Project::factory()->completed()->create(),
        'abandoned' => Project::factory()->abandoned()->create(),
    ];

    $response = $this->actingAs(User::factory()->create())->get(route('projects.index', ['status' => $status]));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('filters.status', $status)
        ->has('projects', 1)
        ->where('projects.0.id', $projects[$status]->id)
        ->where('counts', ['all' => 4, 'active' => 1, 'paused' => 1, 'completed' => 1, 'abandoned' => 1])
    );
})->with(['active', 'paused', 'completed', 'abandoned']);

test('an unknown status falls back to every project', function () {
    Project::factory()->active()->create();
    Project::factory()->completed()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('projects.index', ['status' => 'qualquer']));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('filters.status', null)
        ->has('projects', 2)
    );
});

test('the search matches the title or the client', function (string $search) {
    $match = Project::factory()->paused()->create(['title' => 'Refazer o checkout', 'client_name' => 'Loja Aurora']);
    Project::factory()->paused()->create(['title' => 'Portfólio', 'client_name' => null]);

    $response = $this->actingAs(User::factory()->create())->get(route('projects.index', ['search' => $search]));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('filters.search', trim($search))
        ->has('projects', 1)
        ->where('projects.0.id', $match->id)
        ->where('counts.all', 2)
    );
})->with([
    'by title' => ['checkout'],
    'by client' => ['  aurora '],
]);

test('an empty list renders with zero counts', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('projects.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('projects', [])
        ->where('filters', ['status' => null, 'search' => null])
        ->where('counts', ['all' => 0, 'active' => 0, 'paused' => 0, 'completed' => 0, 'abandoned' => 0])
    );
});
