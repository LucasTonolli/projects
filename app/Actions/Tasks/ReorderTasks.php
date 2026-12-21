<?php

namespace App\Actions\Tasks;

use App\Exceptions\InvalidTransitionException;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReorderTasks
{
    /**
     * Reorder the project's open tasks (drag and drop). $taskIds must list every
     * open task exactly once; the first becomes the "próximo passo". Done tasks
     * keep their positions, and no activity is recorded.
     *
     * @param  array<int, mixed>  $taskIds
     */
    public function handle(Project $project, array $taskIds): void
    {
        Validator::make(
            ['task_ids' => $taskIds],
            [
                'task_ids' => ['required', 'array'],
                'task_ids.*' => ['integer', 'distinct'],
            ],
            [
                'task_ids.required' => 'Informe a nova ordem das tarefas.',
                'task_ids.*.integer' => 'Tarefa inválida.',
                'task_ids.*.distinct' => 'Cada tarefa deve aparecer uma vez só.',
            ],
        )->validate();

        if ($project->status->isArchived()) {
            throw InvalidTransitionException::for('Não é possível reordenar tarefas de um projeto encerrado.');
        }

        DB::transaction(function () use ($project, $taskIds): void {
            /** @var Collection<int, Task> $openTasks */
            $openTasks = $project->tasks()->where('done', false)->lockForUpdate()->get();

            $requested = array_map('intval', $taskIds);
            $expected = $openTasks->modelKeys();
            sort($expected);
            $sortedRequested = $requested;
            sort($sortedRequested);

            if ($sortedRequested !== $expected) {
                throw ValidationException::withMessages([
                    'task_ids' => 'A nova ordem deve conter exatamente as tarefas abertas do projeto.',
                ]);
            }

            $positions = $openTasks->pluck('position')->sort()->values();
            $tasksById = $openTasks->keyBy('id');

            foreach ($requested as $index => $taskId) {
                $task = $tasksById[$taskId];
                $task->position = (int) $positions[$index];
                $task->save();
            }
        });
    }
}
