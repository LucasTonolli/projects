<?php

use App\Enums\IdeaStatus;
use App\Enums\ProjectStatus;
use App\Models\Idea;
use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function promotionPayload(array $overrides = []): array
{
    return [
        'goal' => 'Validar Pix antes do lançamento.',
        'done_criteria' => 'Uma compra de teste aprovada em staging.',
        'first_task' => 'Configurar as credenciais de teste.',
        'client_name' => '',
        'mode' => 'activate',
        ...$overrides,
    ];
}

test('the promotion page shows the idea and the active project', function () {
    $idea = Idea::factory()->inbox()->create(['title' => 'Testar Pix no ambiente de staging']);
    $active = Project::factory()->active()->create(['title' => 'Refazer o checkout']);

    $response = $this->actingAs(User::factory()->create())->get(route('ideas.promotion.create', $idea));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('Ideas/Promote')
        ->where('idea', ['id' => $idea->id, 'title' => 'Testar Pix no ambiente de staging'])
        ->where('activeProject', ['id' => $active->id, 'title' => 'Refazer o checkout'])
    );
});

test('the promotion page of an idea already decided returns with an error toast', function () {
    $idea = Idea::factory()->discarded()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->get(route('ideas.promotion.create', $idea));

    $response->assertRedirect(route('ideas.index'))->assertInertiaFlash('toast.type', 'error');
});

test('promoting an idea creates an active project and returns to the ideas page', function () {
    $idea = Idea::factory()->inbox()->create(['title' => 'Testar Pix no ambiente de staging']);

    $response = $this->actingAs(User::factory()->create())
        ->post(route('ideas.promotion.store', $idea), promotionPayload(['client_name' => 'Loja Exemplo']));

    $response->assertRedirect(route('ideas.index'))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => 'Projeto «Testar Pix no ambiente de staging» criado e ativo.']);
    $project = Project::sole();
    expect($project)
        ->status->toBe(ProjectStatus::Active)
        ->goal->toBe('Validar Pix antes do lançamento.')
        ->client_name->toBe('Loja Exemplo');
    expect($project->tasks()->pluck('title')->all())->toBe(['Configurar as credenciais de teste.']);
    expect($idea->fresh()->status)->toBe(IdeaStatus::Promoted);
});

test('promoting requires goal, done criteria, first task and a mode', function (string $field, mixed $value, string $message) {
    $idea = Idea::factory()->inbox()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->post(route('ideas.promotion.store', $idea), promotionPayload([$field => $value]));

    $response->assertRedirect(route('ideas.index'))->assertSessionHasErrors([$field => $message]);
    expect(Project::count())->toBe(0);
    expect($idea->fresh()->status)->toBe(IdeaStatus::Inbox);
})->with([
    'goal' => ['goal', '', 'O objetivo é obrigatório.'],
    'done criteria' => ['done_criteria', '', 'O critério de pronto é obrigatório.'],
    'first task' => ['first_task', '', 'A primeira tarefa é obrigatória.'],
    'missing mode' => ['mode', '', 'Escolha como criar o projeto.'],
    'unknown mode' => ['mode', 'replace', 'Escolha como criar o projeto.'],
]);

test('activating with a project already active returns with an error toast and creates nothing', function () {
    $current = Project::factory()->active()->create();
    $idea = Idea::factory()->inbox()->create();

    $response = $this->actingAs(User::factory()->create())
        ->from(route('ideas.index'))
        ->post(route('ideas.promotion.store', $idea), promotionPayload());

    $response->assertRedirect(route('ideas.index'))->assertInertiaFlash('toast', [
        'type' => 'error',
        'message' => 'Já existe um projeto ativo. Pause o atual ou mantenha este como pausado.',
    ]);
    expect(Project::count())->toBe(1);
    expect($current->fresh()->status)->toBe(ProjectStatus::Active);
    expect($idea->fresh()->status)->toBe(IdeaStatus::Inbox);
});

test('creating as paused keeps the current project active', function () {
    $current = Project::factory()->active()->create();
    $idea = Idea::factory()->inbox()->create(['title' => 'Testar Pix']);

    $response = $this->actingAs(User::factory()->create())
        ->post(route('ideas.promotion.store', $idea), promotionPayload(['mode' => 'create_paused']));

    $response->assertRedirect(route('ideas.index'))
        ->assertInertiaFlash('toast.message', 'Projeto «Testar Pix» criado como pausado.');
    expect($idea->fresh()->project->status)->toBe(ProjectStatus::Paused);
    expect($current->fresh()->status)->toBe(ProjectStatus::Active);
});

test('pausing the current project activates the new one', function () {
    $current = Project::factory()->active()->create();
    $idea = Idea::factory()->stored()->create();

    $this->actingAs(User::factory()->create())
        ->post(route('ideas.promotion.store', $idea), promotionPayload(['mode' => 'pause_current']));

    expect($idea->fresh()->project->status)->toBe(ProjectStatus::Active);
    expect($current->fresh()->status)->toBe(ProjectStatus::Paused);
});
