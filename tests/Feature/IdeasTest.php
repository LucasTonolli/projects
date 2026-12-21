<?php

use App\Models\Idea;
use App\Models\Project;
use App\Models\Tag;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page from every ideas route', function (string $method, string $route) {
    $idea = Idea::factory()->create();

    $response = $this->{$method}(route($route, $idea));

    $response->assertRedirect(route('login'));
    expect($idea->fresh()->status->value)->toBe('inbox');
})->with([
    'index' => ['get', 'ideas.index'],
    'store' => ['post', 'ideas.storage.store'],
    'discard' => ['post', 'ideas.discard.store'],
    'promotion page' => ['get', 'ideas.promotion.create'],
    'promote' => ['post', 'ideas.promotion.store'],
]);

test('the ideas page renders the inbox queue, the stored ideas and the active project', function () {
    $this->travelTo('2026-12-19 18:00:00');
    $wordpress = Tag::factory()->create(['name' => 'WordPress', 'color' => 'secondary']);
    $older = Idea::factory()->inbox()->create(['title' => 'Criar checklist de publicação', 'created_at' => '2026-12-18 17:50:00']);
    $newer = Idea::factory()->inbox()->excitement(3)->hasAttached($wordpress)->create([
        'title' => 'Testar Pix no ambiente de staging',
        'created_at' => '2026-12-19 08:30:00',
    ]);
    $stored = Idea::factory()->stored()->excitement(2)->create([
        'title' => 'Gerar dados de teste',
        'created_at' => '2026-12-13 20:00:00',
        'stored_at' => '2026-12-16 10:11:00',
    ]);
    Idea::factory()->discarded()->create();
    Idea::factory()->promoted()->create();
    $active = Project::factory()->active()->create(['title' => 'Refazer o checkout']);

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Ideas/Index')
        ->where('inbox', [
            [
                'id' => $newer->id,
                'title' => 'Testar Pix no ambiente de staging',
                'excitement' => 3,
                'tags' => [['id' => $wordpress->id, 'name' => 'WordPress', 'color' => 'secondary']],
                'capturedAt' => '2026-12-19T08:30:00+00:00',
                'storedAt' => null,
            ],
            [
                'id' => $older->id,
                'title' => 'Criar checklist de publicação',
                'excitement' => null,
                'tags' => [],
                'capturedAt' => '2026-12-18T17:50:00+00:00',
                'storedAt' => null,
            ],
        ])
        ->where('stored', [[
            'id' => $stored->id,
            'title' => 'Gerar dados de teste',
            'excitement' => 2,
            'tags' => [],
            'capturedAt' => '2026-12-13T20:00:00+00:00',
            'storedAt' => '2026-12-16T10:11:00+00:00',
        ]])
        ->where('storedCount', 1)
        ->where('filters', ['tag' => null, 'excitement' => null])
        ->where('tags', [])
        ->where('activeProject', ['id' => $active->id, 'title' => 'Refazer o checkout'])
    );
});

test('stored ideas come most recently stored first', function () {
    $first = Idea::factory()->stored(daysAgo: 10)->create();
    $second = Idea::factory()->stored(daysAgo: 1)->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('stored.0.id', $second->id)
        ->where('stored.1.id', $first->id)
    );
});

test('stored ideas can be filtered by tag', function () {
    $laravel = Tag::factory()->create(['name' => 'Laravel']);
    $ux = Tag::factory()->create(['name' => 'UX']);
    $tagged = Idea::factory()->stored()->hasAttached($laravel)->create();
    Idea::factory()->stored()->hasAttached($ux)->create();
    Idea::factory()->inbox()->hasAttached($laravel)->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.index', ['tag' => $laravel->id]));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('stored', fn ($stored) => collect($stored)->pluck('id')->all() === [$tagged->id])
        ->where('storedCount', 2)
        ->where('filters', ['tag' => $laravel->id, 'excitement' => null])
        ->where('tags', [
            ['id' => $laravel->id, 'name' => 'Laravel', 'color' => 'info'],
            ['id' => $ux->id, 'name' => 'UX', 'color' => 'info'],
        ])
    );
});

test('stored ideas can be filtered by excitement', function () {
    $excited = Idea::factory()->stored()->excitement(3)->create();
    Idea::factory()->stored()->excitement(1)->create();
    Idea::factory()->stored()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.index', ['excitement' => 3]));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('stored', fn ($stored) => collect($stored)->pluck('id')->all() === [$excited->id])
        ->where('filters', ['tag' => null, 'excitement' => 3])
    );
});

test('the ideas page has no active project when none is active', function () {
    Project::factory()->paused()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.index'));

    $response->assertInertia(fn (Assert $page) => $page->where('activeProject', null));
});

test('invalid filters are rejected', function (array $query, string $field) {
    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->get(route('ideas.index', $query));

    $response->assertRedirect(route('ideas.index'))->assertSessionHasErrors($field);
})->with([
    'unknown tag' => [['tag' => 999], 'tag'],
    'excitement above 3' => [['excitement' => 4], 'excitement'],
    'excitement below 1' => [['excitement' => 0], 'excitement'],
]);
