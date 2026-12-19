<?php

namespace App\Actions\Projects;

use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AbandonProject
{
    use ValidatesLearning;

    /**
     * active|paused → abandoned. Requires the learning and sets ended_at.
     */
    public function handle(Project $project, ?string $learning): Project
    {
        $this->validateLearning($learning);

        if (! in_array($project->status, [ProjectStatus::Active, ProjectStatus::Paused], true)) {
            throw InvalidTransitionException::for('Só um projeto ativo ou pausado pode ser abandonado.');
        }

        return DB::transaction(function () use ($project, $learning): Project {
            $project->status = ProjectStatus::Abandoned;
            $project->learning = trim((string) $learning);
            $project->ended_at = now();
            $project->save();

            $project->recordActivity(ActivityType::ProjectAbandoned, Str::limit($project->learning, 250));

            return $project;
        });
    }
}
