<?php

use App\Actions\Ideas\StoreIdea;
use App\Models\Idea;
use App\Models\Project;
use App\Models\Review;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page from every review route', function (string $method, string $route, bool $needsReview) {
    $parameters = $needsReview ? [Review::factory()->completed()->create()] : [];

    $response = $this->{$method}(route($route, $parameters));

    $response->assertRedirect(route('login'));
})->with([
    'triage' => ['get', 'review.triage', false],
    'project' => ['get', 'review.project', false],
    'complete' => ['post', 'review.complete', false],
    'summary' => ['get', 'review.summary', true],
]);

test('the triage opens a review and shows the oldest inbox idea first', function () {
    $this->travelTo('2026-12-21 09:00:00');
    $wordpress = Tag::factory()->create(['name' => 'WordPress', 'color' => 'secondary']);
    $oldest = Idea::factory()->inbox()->excitement(3)->hasAttached($wordpress)->create([
        'title' => 'Testar Pix no ambiente de staging',
        'created_at' => '2026-12-10 08:00:00',
    ]);
    Idea::factory()->inbox()->create(['created_at' => '2026-12-18 08:00:00']);
    Idea::factory()->stored()->create();
    $active = Project::factory()->active()->create(['title' => 'Refazer o checkout']);

    $response = $this->actingAs(User::factory()->create())->get(route('review.triage'));

    $review = Review::query()->sole();
    $response->assertInertia(fn (Assert $page) => $page
        ->component('Review/Triage')
        ->where('review', ['id' => $review->id, 'startedAt' => '2026-12-21T09:00:00+00:00', 'completedAt' => null])
        ->where('idea', [
            'id' => $oldest->id,
            'title' => 'Testar Pix no ambiente de staging',
            'excitement' => 3,
            'tags' => [['id' => $wordpress->id, 'name' => 'WordPress', 'color' => 'secondary']],
            'capturedAt' => '2026-12-10T08:00:00+00:00',
            'storedAt' => null,
        ])
        ->where('position', 1)
        ->where('total', 2)
        ->where('reviewed', 0)
        ->where('remaining', 2)
        ->where('activeProject', ['id' => $active->id, 'title' => 'Refazer o checkout'])
    );
});

test('each decision advances the triage without opening a new review', function () {
    [$first, $second] = Idea::factory()->inbox()->count(2)->sequence(
        ['created_at' => now()->subDays(2)],
        ['created_at' => now()->subDay()],
    )->create();
    $user = User::factory()->create();
    $this->actingAs($user)->get(route('review.triage'));

    $this->actingAs($user)
        ->from(route('review.triage'))
        ->post(route('ideas.storage.store', $first))
        ->assertRedirect(route('review.triage'));

    $this->actingAs($user)->get(route('review.triage'))->assertInertia(fn (Assert $page) => $page
        ->where('idea.id', $second->id)
        ->where('position', 2)
        ->where('total', 2)
        ->where('reviewed', 1)
        ->where('remaining', 1)
    );
    expect(Review::query()->count())->toBe(1);
});

test('the triage with an empty inbox has no idea in focus', function () {
    $response = $this->actingAs(User::factory()->create())->get(route('review.triage'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('idea', null)
        ->where('position', null)
        ->where('total', 0)
        ->where('reviewed', 0)
        ->where('remaining', 0)
        ->where('activeProject', null)
    );
});

test('promoting from the triage goes back to the triage', function (?string $returnTo, string $expectedRoute) {
    $idea = Idea::factory()->inbox()->create();

    $response = $this->actingAs(User::factory()->create())->post(route('ideas.promotion.store', $idea), [
        'goal' => 'Objetivo',
        'done_criteria' => 'Critério',
        'first_task' => 'Primeira tarefa',
        'mode' => 'activate',
        'return_to' => $returnTo,
    ]);

    $response->assertRedirect(route($expectedRoute))
        ->assertInertiaFlash('toast.type', 'success');
})->with([
    'from the review' => ['review', 'review.triage'],
    'from the ideas page' => [null, 'ideas.index'],
]);

test('the promotion rejects an unknown return target', function () {
    $idea = Idea::factory()->inbox()->create();

    $response = $this->actingAs(User::factory()->create())->post(route('ideas.promotion.store', $idea), [
        'goal' => 'Objetivo',
        'done_criteria' => 'Critério',
        'first_task' => 'Primeira tarefa',
        'mode' => 'activate',
        'return_to' => 'https://example.com',
    ]);

    $response->assertSessionHasErrors('return_to');
});

test('the project step shows the active project and the paused ones', function () {
    Review::factory()->create();
    $active = Project::factory()->active()->create(['title' => 'Refazer o checkout', 'goal' => 'Reduzir etapas da compra.']);
    $nextStep = Task::factory()->for($active)->create(['title' => 'Mapear os campos obrigatórios']);
    $paused = Project::factory()->paused('Esperando o cliente.')->create(['title' => 'Portfólio']);

    $response = $this->actingAs(User::factory()->create())->get(route('review.project'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Review/Project')
        ->where('activeProject.id', $active->id)
        ->where('activeProject.goal', 'Reduzir etapas da compra.')
        ->where('activeProject.health', 'on_track')
        ->where('activeProject.nextTask', ['id' => $nextStep->id, 'title' => 'Mapear os campos obrigatórios'])
        ->where('activeProject.progress', ['done' => 0, 'total' => 1])
        ->where('pausedProjects', [
            ['id' => $paused->id, 'title' => 'Portfólio', 'pauseReason' => 'Esperando o cliente.', 'lastActivityAt' => null],
        ])
    );
});

test('the project step without an open review goes to the triage', function () {
    Review::factory()->completed()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('review.project'));

    $response->assertRedirect(route('review.triage'));
});

test('completing the review shows its summary', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get(route('review.triage'));
    app(StoreIdea::class)->handle(Idea::factory()->inbox()->create());
    $active = Project::factory()->active()->create(['title' => 'Refazer o checkout']);
    $nextStep = Task::factory()->for($active)->create(['title' => 'Mapear os campos obrigatórios']);

    $response = $this->actingAs($user)->post(route('review.complete'));

    $review = Review::query()->sole();
    $response->assertRedirect(route('review.summary', $review));
    $this->actingAs($user)->get(route('review.summary', $review))->assertInertia(fn (Assert $page) => $page
        ->component('Review/Summary')
        ->where('review.completedAt', $review->completed_at->toIso8601String())
        ->where('summary', ['triaged' => 1, 'stored' => 1, 'discarded' => 0, 'promoted' => 0])
        ->where('activeProject.title', 'Refazer o checkout')
        ->where('activeProject.nextTask.id', $nextStep->id)
    );
});

test('completing without an open review returns with an error toast', function () {
    $response = $this->actingAs(User::factory()->create())
        ->from(route('review.project'))
        ->post(route('review.complete'));

    $response->assertRedirect(route('review.project'))
        ->assertInertiaFlash('toast.type', 'error');
});

test('the summary of a review still in progress goes to the triage', function () {
    $review = Review::factory()->create();

    $response = $this->actingAs(User::factory()->create())->get(route('review.summary', $review));

    $response->assertRedirect(route('review.triage'));
});
