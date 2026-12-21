<?php

use App\Actions\Projects\AbandonProject;
use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('archive.index'));

    $response->assertRedirect(route('login'));
});

test('the archive lists ended projects, most recently ended first', function () {
    $this->travelTo('2026-12-19 18:00:00');
    $older = Project::factory()->abandoned()->create([
        'title' => 'Criar um tema base WordPress',
        'started_at' => '2026-10-31 09:00:00',
        'ended_at' => '2026-11-09 17:00:00',
        'learning' => 'Um padrão de blocos resolve mais casos do que um tema inteiro.',
    ]);
    $newer = Project::factory()->completed()->create([
        'title' => 'Padronizar deploy no Laravel',
        'started_at' => '2026-11-08 09:00:00',
        'ended_at' => '2026-11-26 17:00:00',
        'learning' => 'Testar o rollback cedo tornou o deploy mais previsível.',
    ]);
    Project::factory()->active()->create();
    Project::factory()->paused()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('archive.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Archive/Index')
        ->where('projects', [
            [
                'id' => $newer->id,
                'title' => 'Padronizar deploy no Laravel',
                'status' => 'completed',
                'durationInDays' => 18,
                'startedAt' => '2026-11-08T09:00:00+00:00',
                'endedAt' => '2026-11-26T17:00:00+00:00',
                'learning' => 'Testar o rollback cedo tornou o deploy mais previsível.',
            ],
            [
                'id' => $older->id,
                'title' => 'Criar um tema base WordPress',
                'status' => 'abandoned',
                'durationInDays' => 9,
                'startedAt' => '2026-10-31T09:00:00+00:00',
                'endedAt' => '2026-11-09T17:00:00+00:00',
                'learning' => 'Um padrão de blocos resolve mais casos do que um tema inteiro.',
            ],
        ])
        ->where('filter', null)
        ->where('counts', ['all' => 2, 'completed' => 1, 'abandoned' => 1])
    );
});

test('the archive filters by outcome and keeps the counts of every tab', function (string $outcome) {
    $completed = Project::factory()->completed()->count(2)->create();
    $abandoned = Project::factory()->abandoned()->create();
    $expectedIds = $outcome === 'completed' ? $completed->pluck('id')->all() : [$abandoned->id];

    $response = $this->actingAs(User::factory()->create())->get(route('archive.index', ['outcome' => $outcome]));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('filter', $outcome)
        ->where('projects', fn ($projects) => collect($projects)->pluck('id')->sort()->values()->all() === collect($expectedIds)->sort()->values()->all())
        ->where('counts', ['all' => 3, 'completed' => 2, 'abandoned' => 1])
    );
})->with(['completed', 'abandoned']);

test('an unknown filter falls back to every archived project', function (string $outcome) {
    Project::factory()->completed()->create();
    Project::factory()->abandoned()->create();
    Project::factory()->active()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('archive.index', ['outcome' => $outcome]));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('filter', null)
        ->has('projects', 2)
    );
})->with(['active', 'paused', 'qualquer']);

test('an abandoned project that was paused shows up in the archive', function () {
    $project = Project::factory()->paused()->create();
    app(AbandonProject::class)->handle($project, 'Não fazia mais sentido.');

    $response = $this->actingAs(User::factory()->create())->get(route('archive.index', ['outcome' => 'abandoned']));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('projects.0.id', $project->id)
        ->where('projects.0.learning', 'Não fazia mais sentido.')
    );
});

test('an empty archive renders with zero counts', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('archive.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('projects', [])
        ->where('counts', ['all' => 0, 'completed' => 0, 'abandoned' => 0])
    );
});
