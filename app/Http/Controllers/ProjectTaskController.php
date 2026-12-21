<?php

namespace App\Http\Controllers;

use App\Actions\Tasks\AddTask;
use App\Actions\Tasks\ReorderTasks;
use App\Http\Requests\ReorderTasksRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ProjectTaskController extends Controller
{
    /**
     * "+ Adicionar tarefa": appended to the end of the list.
     */
    public function store(StoreTaskRequest $request, Project $project, AddTask $addTask): RedirectResponse
    {
        $addTask->handle($project, $request->string('title')->toString());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Tarefa adicionada.']);

        return back();
    }

    /**
     * Drag and drop of the open tasks. No toast: the list itself shows the result.
     */
    public function reorder(ReorderTasksRequest $request, Project $project, ReorderTasks $reorderTasks): RedirectResponse
    {
        $reorderTasks->handle($project, $request->taskIds());

        return back();
    }
}
