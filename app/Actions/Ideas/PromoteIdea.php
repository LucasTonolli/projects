<?php

namespace App\Actions\Ideas;

use App\Actions\Projects\ActiveProjectSlot;
use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Enums\ProjectStatus;
use App\Enums\PromotionMode;
use App\Exceptions\InvalidTransitionException;
use App\Models\Idea;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PromoteIdea
{
    public function __construct(private ActiveProjectSlot $slot) {}

    /**
     * inbox|stored → promoted. Requires goal, done criteria and the first task;
     * creates the project and links both sides.
     *
     * The optional pause_reason is recorded on the project paused by
     * PromotionMode::PauseCurrent (a default reason is used when empty).
     *
     * @param  array{goal?: string|null, done_criteria?: string|null, first_task?: string|null, client_name?: string|null, pause_reason?: string|null}  $input
     * @param  Project|null  $replacing  Project to pause with PromotionMode::PauseCurrent; defaults to the only active one when the limit is 1.
     */
    public function handle(Idea $idea, array $input, PromotionMode $mode = PromotionMode::Activate, ?Project $replacing = null): Project
    {
        $data = Validator::make($input, [
            'goal' => ['required', 'string', 'max:5000'],
            'done_criteria' => ['required', 'string', 'max:5000'],
            'first_task' => ['required', 'string', 'max:255'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'pause_reason' => ['nullable', 'string', 'max:255', 'not_regex:/[\r\n]/'],
        ], [
            'goal.required' => 'O objetivo é obrigatório.',
            'goal.max' => 'O objetivo deve ter no máximo 5000 caracteres.',
            'done_criteria.required' => 'O critério de pronto é obrigatório.',
            'done_criteria.max' => 'O critério de pronto deve ter no máximo 5000 caracteres.',
            'first_task.required' => 'A primeira tarefa é obrigatória.',
            'first_task.max' => 'A primeira tarefa deve ter no máximo 255 caracteres.',
            'client_name.max' => 'O cliente deve ter no máximo 255 caracteres.',
            'pause_reason.max' => 'O motivo da pausa deve ter no máximo 255 caracteres.',
            'pause_reason.not_regex' => 'O motivo da pausa deve ter uma linha só.',
        ])->validate();

        if (! $idea->status->isOpen()) {
            throw InvalidTransitionException::for('Só uma ideia na caixa de entrada ou guardada pode ser promovida.');
        }

        return DB::transaction(function () use ($idea, $data, $mode, $replacing): Project {
            $project = new Project([
                'title' => $idea->title,
                'goal' => trim($data['goal']),
                'done_criteria' => trim($data['done_criteria']),
                'client_name' => filled($data['client_name'] ?? null) ? trim($data['client_name']) : null,
            ]);
            $project->idea()->associate($idea);
            $project->started_at = now();

            $startsActive = match ($mode) {
                PromotionMode::CreatePaused => false,
                PromotionMode::Activate, PromotionMode::PauseCurrent => true,
            };

            if ($startsActive) {
                $this->slot->claim(
                    $project,
                    swap: $mode === PromotionMode::PauseCurrent,
                    replacing: $replacing,
                    pauseReason: $data['pause_reason'] ?? null,
                );
            }

            $project->status = $startsActive ? ProjectStatus::Active : ProjectStatus::Paused;
            $project->pause_reason = $startsActive ? null : 'Criado como pausado: já havia um projeto ativo.';
            $project->save();

            $project->tasks()->create(['title' => trim($data['first_task']), 'position' => 1]);
            $project->tags()->sync($idea->tags()->pluck('tags.id'));

            $idea->status = IdeaStatus::Promoted;
            $idea->project()->associate($project);
            $idea->save();

            $idea->recordActivity(ActivityType::IdeaPromoted, "Virou o projeto «{$project->title}».");
            $project->recordActivity(ActivityType::IdeaPromoted, 'Objetivo, critério de pronto e primeira tarefa registrados.');

            if ($startsActive) {
                $project->recordActivity(ActivityType::ProjectActivated, "{$project->title} passou a ser o projeto ativo.");
            } else {
                $project->recordActivity(ActivityType::ProjectCreated, 'Criado como pausado.');
            }

            return $project;
        });
    }
}
