<?php

use App\Actions\Ideas\DiscardIdea;
use App\Actions\Ideas\PromoteIdea;
use App\Enums\PromotionMode;
use App\Models\Idea;
use App\Models\Tag;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('ideas.decided'));

    $response->assertRedirect(route('login'));
});

test('the page lists discarded and promoted ideas, most recently decided first', function () {
    $wordpress = Tag::factory()->create(['name' => 'WordPress', 'color' => 'secondary']);
    $this->travelTo('2026-12-10 08:00:00');
    $discarded = Idea::factory()->inbox()->excitement(1)->hasAttached($wordpress)->create(['title' => 'Kit de ícones']);
    $promoted = Idea::factory()->inbox()->create(['title' => 'Refazer o checkout']);
    $this->travelTo('2026-12-12 10:00:00');
    app(DiscardIdea::class)->handle($discarded, 'Já existe pronto.');
    $this->travelTo('2026-12-15 11:00:00');
    $project = app(PromoteIdea::class)->handle($promoted, [
        'goal' => 'Reduzir etapas da compra.',
        'done_criteria' => 'Checkout em uma etapa.',
        'first_task' => 'Mapear os campos obrigatórios',
    ], PromotionMode::Activate);
    Idea::factory()->inbox()->create();
    Idea::factory()->stored()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.decided'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Ideas/Decided')
        ->where('ideas', [
            [
                'id' => $promoted->id,
                'title' => 'Refazer o checkout',
                'status' => 'promoted',
                'excitement' => null,
                'tags' => [],
                'capturedAt' => '2026-12-10T08:00:00+00:00',
                'decidedAt' => '2026-12-15T11:00:00+00:00',
                'discardReason' => null,
                'project' => ['id' => $project->id, 'title' => 'Refazer o checkout', 'status' => 'active'],
            ],
            [
                'id' => $discarded->id,
                'title' => 'Kit de ícones',
                'status' => 'discarded',
                'excitement' => 1,
                'tags' => [['id' => $wordpress->id, 'name' => 'WordPress', 'color' => 'secondary']],
                'capturedAt' => '2026-12-10T08:00:00+00:00',
                'decidedAt' => '2026-12-12T10:00:00+00:00',
                'discardReason' => 'Já existe pronto.',
                'project' => null,
            ],
        ])
        ->where('filter', null)
        ->where('counts', ['all' => 2, 'discarded' => 1, 'promoted' => 1])
    );
});

test('an idea without a recorded decision has no decision date', function () {
    $idea = Idea::factory()->discarded()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.decided'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('ideas.0.id', $idea->id)
        ->where('ideas.0.decidedAt', null)
    );
});

test('the page filters by status and keeps the counts of every filter', function (string $status) {
    $ideas = [
        'discarded' => Idea::factory()->discarded()->create(),
        'promoted' => Idea::factory()->promoted()->create(),
    ];
    Idea::factory()->discarded()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.decided', ['status' => $status]));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('filter', $status)
        ->where('ideas', fn ($items) => collect($items)->pluck('status')->unique()->values()->all() === [$status])
        ->where('ideas', fn ($items) => collect($items)->pluck('id')->contains($ideas[$status]->id))
        ->where('counts', ['all' => 3, 'discarded' => 2, 'promoted' => 1])
    );
})->with(['discarded', 'promoted']);

test('an unknown filter falls back to every decided idea', function (string $status) {
    Idea::factory()->discarded()->create();
    Idea::factory()->promoted()->create();
    Idea::factory()->inbox()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.decided', ['status' => $status]));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('filter', null)
        ->has('ideas', 2)
    );
})->with(['inbox', 'stored', 'qualquer']);

test('an empty page renders with zero counts', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('ideas.decided'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('ideas', [])
        ->where('counts', ['all' => 0, 'discarded' => 0, 'promoted' => 0])
    );
});
