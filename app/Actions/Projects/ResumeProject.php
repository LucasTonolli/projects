<?php

namespace App\Actions\Projects;

use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ResumeProject
{
    public function __construct(private ActiveProjectSlot $slot) {}

    /**
     * paused → active. With the limit reached, swaps places: the current active
     * project ($replacing, or the only active one when the limit is 1) is paused.
     */
    public function handle(Project $project, ?Project $replacing = null, ?string $replacingPauseReason = null): Project
    {
        if ($project->status !== ProjectStatus::Paused) {
            throw InvalidTransitionException::for('Só um projeto pausado pode ser retomado.');
        }

        return DB::transaction(function () use ($project, $replacing, $replacingPauseReason): Project {
            $this->slot->claim($project, swap: true, replacing: $replacing, pauseReason: $replacingPauseReason);

            $project->status = ProjectStatus::Active;
            $project->pause_reason = null;
            $project->save();

            $project->recordActivity(ActivityType::ProjectResumed, "{$project->title} voltou a ser o projeto ativo.");

            return $project;
        });
    }
}
