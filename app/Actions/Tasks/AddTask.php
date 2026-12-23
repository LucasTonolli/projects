<?php

namespace App\Actions\Tasks;

use App\Enums\ActivityType;
use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AddTask
{
    /**
     * Append a task to the end of the project's list.
     */
    public function handle(Project $project, ?string $title): Task
    {
        Validator::make(
            ['title' => $title],
            ['title' => ['required', 'string', 'max:255']],
            [
                'title.required' => 'O título da tarefa é obrigatório.',
                'title.max' => 'O título da tarefa deve ter no máximo 255 caracteres.',
            ],
        )->validate();

        if ($project->status->isArchived()) {
            throw InvalidTransitionException::for('Não é possível adicionar tarefas a um projeto encerrado.');
        }

        return DB::transaction(function () use ($project, $title): Task {
            // Serialize appends by locking the project row (PostgreSQL rejects FOR UPDATE with max()).
            Project::query()->whereKey($project->getKey())->lockForUpdate()->first();
            $position = (int) $project->tasks()->max('position') + 1;

            $task = $project->tasks()->create([
                'title' => trim((string) $title),
                'position' => $position,
            ]);

            $project->recordActivity(ActivityType::TaskAdded, $task->title);

            return $task;
        });
    }
}
