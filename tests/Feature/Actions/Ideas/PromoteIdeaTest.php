<?php

use App\Actions\Ideas\PromoteIdea;
use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Enums\ProjectStatus;
use App\Enums\PromotionMode;
use App\Exceptions\ActiveProjectLimitReachedException;
use App\Exceptions\InvalidTransitionException;
use App\Models\Idea;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Validation\ValidationException;

function promotionInput(array $overrides = []): array
{
    return [
        'goal' => 'Validar Pix antes de liberar o novo checkout.',
        'done_criteria' => 'Registrar uma compra de teste aprovada em staging.',
        'first_task' => 'Configurar as credenciais de teste.',
        ...$overrides,
    ];
}

it('creates an active project linked to the idea with its first task', function () {
    $this->travelTo('2026-12-19 09:08:00');
    $tag = Tag::factory()->create();
    $idea = Idea::factory()->inbox()->hasAttached($tag)->create(['title' => 'Testar Pix no ambiente de staging']);

    $project = app(PromoteIdea::class)->handle($idea, promotionInput(['client_name' => 'Loja Exemplo']));

    expect($project->fresh())
        ->title->toBe('Testar Pix no ambiente de staging')
        ->status->toBe(ProjectStatus::Active)
        ->goal->toBe('Validar Pix antes de liberar o novo checkout.')
        ->done_criteria->toBe('Registrar uma compra de teste aprovada em staging.')
        ->client_name->toBe('Loja Exemplo')
        ->idea_id->toBe($idea->id)
        ->started_at->toDateTimeString()->toBe('2026-12-19 09:08:00');
    expect($project->tasks()->pluck('title')->all())->toBe(['Configurar as credenciais de teste.']);
    expect($project->tags()->pluck('tags.id')->all())->toBe([$tag->id]);
    expect($idea->fresh())
        ->status->toBe(IdeaStatus::Promoted)
        ->project_id->toBe($project->id);
    expect($idea->activities()->pluck('type')->all())->toBe([ActivityType::IdeaPromoted]);
    expect($project->activities()->orderBy('id')->pluck('type')->all())
        ->toBe([ActivityType::IdeaPromoted, ActivityType::ProjectActivated]);
});

it('promotes a stored idea', function () {
    $idea = Idea::factory()->stored()->create();

    app(PromoteIdea::class)->handle($idea, promotionInput());

    expect($idea->fresh()->status)->toBe(IdeaStatus::Promoted);
});

it('leaves the client empty when not given', function () {
    $project = app(PromoteIdea::class)->handle(Idea::factory()->create(), promotionInput(['client_name' => '']));

    expect($project->client_name)->toBeNull();
});

it('requires goal, done criteria and first task', function (string $field, string $message) {
    $idea = Idea::factory()->inbox()->create();

    expect(fn () => app(PromoteIdea::class)->handle($idea, promotionInput([$field => ''])))
        ->toThrow(ValidationException::class, $message);

    expect(Project::count())->toBe(0);
    expect($idea->fresh()->status)->toBe(IdeaStatus::Inbox);
})->with([
    'goal' => ['goal', 'O objetivo é obrigatório.'],
    'done criteria' => ['done_criteria', 'O critério de pronto é obrigatório.'],
    'first task' => ['first_task', 'A primeira tarefa é obrigatória.'],
]);

it('rejects promoting an idea that was already decided', function (Closure $makeIdea) {
    $idea = $makeIdea();
    $projectsBefore = Project::count();

    expect(fn () => app(PromoteIdea::class)->handle($idea, promotionInput()))
        ->toThrow(InvalidTransitionException::class);

    expect(Project::count())->toBe($projectsBefore);
})->with([
    'discarded' => [fn () => Idea::factory()->discarded()->create()],
    'promoted' => [fn () => Idea::factory()->promoted()->create()],
]);

describe('active project limit', function () {
    it('refuses to activate when the limit is reached and creates nothing', function () {
        $current = Project::factory()->active()->create();
        $idea = Idea::factory()->inbox()->create();

        expect(fn () => app(PromoteIdea::class)->handle($idea, promotionInput()))
            ->toThrow(ActiveProjectLimitReachedException::class);

        expect(Project::count())->toBe(1);
        expect($current->fresh()->status)->toBe(ProjectStatus::Active);
        expect($idea->fresh()->status)->toBe(IdeaStatus::Inbox);
    });

    it('creates the new project as paused and keeps the current one active', function () {
        $current = Project::factory()->active()->create();

        $project = app(PromoteIdea::class)->handle(Idea::factory()->create(), promotionInput(), PromotionMode::CreatePaused);

        expect($project->fresh()->status)->toBe(ProjectStatus::Paused);
        expect($current->fresh()->status)->toBe(ProjectStatus::Active);
        expect($project->activities()->orderBy('id')->pluck('type')->all())
            ->toBe([ActivityType::IdeaPromoted, ActivityType::ProjectCreated]);
    });

    it('pauses the current project with a default reason and activates the new one', function () {
        $current = Project::factory()->active()->create();
        $idea = Idea::factory()->create(['title' => 'Testar Pix']);

        $project = app(PromoteIdea::class)->handle($idea, promotionInput(), PromotionMode::PauseCurrent);

        expect($project->fresh()->status)->toBe(ProjectStatus::Active);
        expect($current->fresh())
            ->status->toBe(ProjectStatus::Paused)
            ->pause_reason->toBe('Pausado para ativar «Testar Pix».');
        expect($current->activities()->pluck('type')->all())->toBe([ActivityType::ProjectPaused]);
    });

    it('records the given reason on the paused project', function () {
        $current = Project::factory()->active()->create();

        app(PromoteIdea::class)->handle(
            Idea::factory()->create(),
            promotionInput(['pause_reason' => 'O checkout tem prazo do cliente.']),
            PromotionMode::PauseCurrent,
        );

        expect($current->fresh()->pause_reason)->toBe('O checkout tem prazo do cliente.');
    });

    it('activates directly when there is room', function (PromotionMode $mode) {
        $project = app(PromoteIdea::class)->handle(Idea::factory()->create(), promotionInput(), $mode);

        expect($project->fresh()->status)->toBe(ProjectStatus::Active);
    })->with([
        'activate' => [PromotionMode::Activate],
        'pause current without an active project' => [PromotionMode::PauseCurrent],
    ]);

    it('follows the configured limit', function () {
        config(['hub.max_active_projects' => 2]);
        Project::factory()->active()->create();

        $project = app(PromoteIdea::class)->handle(Idea::factory()->create(), promotionInput());

        expect($project->fresh()->status)->toBe(ProjectStatus::Active);
        expect(Project::query()->active()->count())->toBe(2);
    });

    it('requires choosing which project to pause when the limit is above one', function () {
        config(['hub.max_active_projects' => 2]);
        Project::factory()->active()->count(2)->create();

        expect(fn () => app(PromoteIdea::class)->handle(Idea::factory()->create(), promotionInput(), PromotionMode::PauseCurrent))
            ->toThrow(ActiveProjectLimitReachedException::class);

        expect(Project::query()->active()->count())->toBe(2);
    });

    it('pauses the chosen project when the limit is above one', function () {
        config(['hub.max_active_projects' => 2]);
        [$first, $second] = Project::factory()->active()->count(2)->create();

        app(PromoteIdea::class)->handle(Idea::factory()->create(), promotionInput(), PromotionMode::PauseCurrent, $second);

        expect($first->fresh()->status)->toBe(ProjectStatus::Active);
        expect($second->fresh()->status)->toBe(ProjectStatus::Paused);
    });
});
