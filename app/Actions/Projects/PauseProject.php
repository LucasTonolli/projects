<?php

namespace App\Actions\Projects;

use App\Enums\ActivityType;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PauseProject
{
    /**
     * active → paused. Requires a one-line reason.
     */
    public function handle(Project $project, ?string $reason): Project
    {
        Validator::make(
            ['pause_reason' => $reason],
            ['pause_reason' => ['required', 'string', 'max:255', 'not_regex:/[\r\n]/']],
            [
                'pause_reason.required' => 'Informe o motivo da pausa.',
                'pause_reason.max' => 'O motivo da pausa deve ter no máximo 255 caracteres.',
                'pause_reason.not_regex' => 'O motivo da pausa deve ter uma linha só.',
            ],
            ['pause_reason' => 'motivo da pausa'],
        )->validate();

        if ($project->status !== ProjectStatus::Active) {
            throw InvalidTransitionException::for('Só um projeto ativo pode ser pausado.');
        }

        return DB::transaction(function () use ($project, $reason): Project {
            $project->status = ProjectStatus::Paused;
            $project->pause_reason = trim((string) $reason);
            $project->save();

            $project->recordActivity(ActivityType::ProjectPaused, $project->pause_reason);

            return $project;
        });
    }
}
