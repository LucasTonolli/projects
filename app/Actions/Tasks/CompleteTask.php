<?php

namespace App\Actions\Tasks;

use App\Enums\ActivityType;
use App\Exceptions\InvalidTransitionException;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class CompleteTask
{
    /**
     * Mark the task as done. Completing a done task is a no-op (no new activity).
     */
    public function handle(Task $task): Task
    {
        if ($task->project->status->isArchived()) {
            throw InvalidTransitionException::for('Não é possível concluir tarefas de um projeto encerrado.');
        }

        if ($task->done) {
            return $task;
        }

        return DB::transaction(function () use ($task): Task {
            $task->done = true;
            $task->done_at = now();
            $task->save();

            $task->project->recordActivity(ActivityType::TaskCompleted, $task->title);

            return $task;
        });
    }
}
