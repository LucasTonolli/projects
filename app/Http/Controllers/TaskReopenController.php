<?php

namespace App\Http\Controllers;

use App\Actions\Tasks\ReopenTask;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class TaskReopenController extends Controller
{
    /**
     * Uncheck a done task.
     */
    public function store(Task $task, ReopenTask $reopenTask): RedirectResponse
    {
        $reopenTask->handle($task);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tarefa reaberta.']);

        return back();
    }
}
