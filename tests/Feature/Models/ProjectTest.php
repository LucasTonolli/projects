<?php

use App\Enums\ActivityType;
use App\Enums\ProjectHealth;
use App\Models\Activity;
use App\Models\Project;
use App\Models\Task;

describe('health', function () {
    beforeEach(fn () => $this->travelTo('2026-12-19 12:00:00'));

    it('is on track with an open task, recent activity and no past target date', function () {
        $project = Project::factory()->active()->has(Task::factory())->create(['target_date' => '2026-12-19']);
        Activity::factory()->for($project, 'subject')->create(['created_at' => '2026-12-18 16:20:00']);

        expect($project->health)->toBe(ProjectHealth::OnTrack);
    });

    it('is overdue when the target date has passed', function () {
        $project = Project::factory()->active()->has(Task::factory())->create(['target_date' => '2026-12-18']);

        expect($project->health)->toBe(ProjectHealth::Overdue);
    });

    it('has no next step when every task is done', function () {
        $project = Project::factory()->active()->has(Task::factory()->done())->create();

        expect($project->health)->toBe(ProjectHealth::NoNextStep);
    });

    it('is cooling after more than 14 days without activity', function () {
        $project = Project::factory()->active()->has(Task::factory())->create(['started_at' => '2026-11-01 09:00:00']);
        Activity::factory()->for($project, 'subject')->create(['created_at' => '2026-12-04 11:59:00']);

        expect($project->health)->toBe(ProjectHealth::Cooling);
    });

    it('is not cooling at exactly 14 days without activity', function () {
        $project = Project::factory()->active()->has(Task::factory())->create(['started_at' => '2026-11-01 09:00:00']);
        Activity::factory()->for($project, 'subject')->create(['created_at' => '2026-12-05 12:00:00']);

        expect($project->health)->toBe(ProjectHealth::OnTrack);
    });

    it('counts from the start date when there is no activity yet', function () {
        $project = Project::factory()->active()->has(Task::factory())->create(['started_at' => '2026-12-01 09:00:00']);

        expect($project->health)->toBe(ProjectHealth::Cooling);
    });

    it('reports overdue before missing next step and cooling', function () {
        $project = Project::factory()->active()->create([
            'target_date' => '2026-12-01',
            'started_at' => '2026-10-01 09:00:00',
        ]);

        expect($project->health)->toBe(ProjectHealth::Overdue);
    });

    it('reports missing next step before cooling', function () {
        $project = Project::factory()->active()->create(['started_at' => '2026-10-01 09:00:00']);

        expect($project->health)->toBe(ProjectHealth::NoNextStep);
    });

    it('is only calculated for the active project', function (string $state) {
        $project = Project::factory()->{$state}()->create(['target_date' => '2026-12-01']);

        expect($project->health)->toBeNull();
    })->with(['paused', 'completed', 'abandoned']);

    it('uses the configured cooling period', function () {
        config(['hub.cooling_after_days' => 30]);
        $project = Project::factory()->active()->has(Task::factory())->create(['started_at' => '2026-12-01 09:00:00']);

        expect($project->health)->toBe(ProjectHealth::OnTrack);
    });
});

it('takes the first open task by position as the next step', function () {
    $project = Project::factory()->create();
    Task::factory()->for($project)->sequence(
        ['title' => 'Revisar o fluxo atual de compra', 'position' => 1, 'done' => true],
        ['title' => 'Redesenhar o formulário de endereço', 'position' => 3],
        ['title' => 'Mapear os campos obrigatórios', 'position' => 2],
    )->count(3)->create();

    expect($project->nextTask->title)->toBe('Mapear os campos obrigatórios');
    expect(Project::query()->with('nextTask')->find($project->id)->nextTask->title)->toBe('Mapear os campos obrigatórios');
});

it('reports the task progress with or without preloaded counts', function () {
    $project = Project::factory()->create();
    Task::factory()->for($project)->done()->count(3)->create();
    Task::factory()->for($project)->count(5)->create();

    expect($project->task_progress)->toBe(['done' => 3, 'total' => 8]);
    expect(Project::query()->withTaskProgress()->find($project->id)->task_progress)->toBe(['done' => 3, 'total' => 8]);
});

it('takes the most recent activity as the last activity', function () {
    $project = Project::factory()->create();
    Activity::factory()->for($project, 'subject')->sequence(
        ['type' => ActivityType::TaskCompleted, 'created_at' => '2026-12-01 16:20:00'],
        ['type' => ActivityType::ProjectActivated, 'created_at' => '2026-11-27 09:12:00'],
    )->count(2)->create();

    expect($project->lastActivity->type)->toBe(ActivityType::TaskCompleted);
});

it('has no duration until it ends', function () {
    $project = Project::factory()->active()->create();

    expect($project->duration_in_days)->toBeNull();
});

it('ignores the status in mass assignment', function () {
    $project = new Project(['title' => 'Projeto', 'status' => 'completed', 'learning' => 'x']);

    expect($project->status)->toBeNull();
    expect($project->learning)->toBeNull();
});
