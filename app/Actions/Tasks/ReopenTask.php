<?php

namespace App\Actions\Tasks;

use App\Enums\ActivityType;
use App\Exceptions\InvalidTransitionException;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class ReopenTask
{
    /**
     * Mark a done task as open again. Reopening an open task is a no-op.
     */
    public function handle(Task $task): Task
    {
        if ($task->project->status->isArchived()) {
            throw InvalidTransitionException::for('Não é possível reabrir tarefas de um projeto encerrado.');
        }

        if (! $task->done) {
            return $task;
        }

        return DB::transaction(function () use ($task): Task {
            $task->done = false;
            $task->done_at = null;
            $task->save();

            $task->project->recordActivity(ActivityType::TaskReopened, $task->title);

            return $task;
        });
    }
}
