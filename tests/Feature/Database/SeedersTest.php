<?php

use App\Enums\ProjectHealth;
use App\Models\Idea;
use App\Models\Project;
use App\Models\Tag;
use Database\Seeders\DemoSeeder;
use Database\Seeders\TagSeeder;

it('seeds the five fixed tags only once', function () {
    $this->seed(TagSeeder::class);
    $this->seed(TagSeeder::class);

    expect(Tag::query()->fixed()->orderBy('id')->pluck('name')->all())
        ->toBe(['SaaS', 'cliente', 'pessoal', 'estudo', 'conteúdo']);
});

it('seeds the sample data shown in the designs', function () {
    $this->travelTo('2026-12-19 18:00:00');

    $this->seed([TagSeeder::class, DemoSeeder::class]);

    $active = Project::query()->active()->withTaskProgress()->sole();
    expect($active)
        ->title->toBe('Refazer o checkout')
        ->goal->toBe('Reduzir etapas da compra.')
        ->health->toBe(ProjectHealth::OnTrack)
        ->task_progress->toBe(['done' => 3, 'total' => 8]);
    expect($active->nextTask->title)->toBe('Mapear os campos obrigatórios');
    expect(Project::query()->paused()->orderBy('id')->pluck('title')->all())
        ->toBe(['Revisar portfólio', 'Organizar snippets Laravel']);
    expect(Project::query()->archived()->orderBy('ended_at')->get()->map(fn (Project $project): array => [
        $project->title, $project->status->value, $project->duration_in_days, $project->ended_at->toDateString(),
    ])->all())->toBe([
        ['Criar um tema base WordPress', 'abandoned', 9, '2026-11-09'],
        ['Padronizar deploy no Laravel', 'completed', 18, '2026-11-26'],
    ]);
    expect(Idea::query()->inbox()->count())->toBe(7);
    expect(Idea::query()->inbox()->latest()->limit(2)->pluck('title')->all())
        ->toBe(['Testar Pix no ambiente de staging', 'Criar checklist de publicação']);
    expect(Idea::query()->stored()->count())->toBe(12);
    expect(now()->toDateTimeString())->toBe('2026-12-19 18:00:00');
});
