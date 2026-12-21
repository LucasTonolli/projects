<?php

namespace App\Http\Controllers;

use App\Actions\Tasks\CompleteTask;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class TaskCompletionController extends Controller
{
    /**
     * Mark the task as done ("Concluir tarefa").
     */
    public function store(Task $task, CompleteTask $completeTask): RedirectResponse
    {
        $completeTask->handle($task);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tarefa concluída.']);

        return back();
    }
}
