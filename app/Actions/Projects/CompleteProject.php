<?php

namespace App\Actions\Projects;

use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CompleteProject
{
    use ValidatesLearning;

    /**
     * active → completed. Requires the learning and sets ended_at.
     */
    public function handle(Project $project, ?string $learning): Project
    {
        $this->validateLearning($learning);

        if ($project->status !== ProjectStatus::Active) {
            throw InvalidTransitionException::for('Só um projeto ativo pode ser concluído.');
        }

        return DB::transaction(function () use ($project, $learning): Project {
            $project->status = ProjectStatus::Completed;
            $project->learning = trim((string) $learning);
            $project->ended_at = now();
            $project->save();

            $project->recordActivity(ActivityType::ProjectCompleted, Str::limit($project->learning, 250));

            return $project;
        });
    }
}
