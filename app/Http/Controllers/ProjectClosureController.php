<?php

namespace App\Http\Controllers;

use App\Actions\Projects\AbandonProject;
use App\Actions\Projects\CompleteProject;
use App\Enums\ProjectStatus;
use App\Http\Requests\CloseProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ProjectClosureController extends Controller
{
    /**
     * "Encerrar projeto": completed or abandoned, with the learning. Goes back to the Painel.
     */
    public function store(
        CloseProjectRequest $request,
        Project $project,
        CompleteProject $completeProject,
        AbandonProject $abandonProject,
    ): RedirectResponse {
        $learning = $request->string('learning')->toString();

        if ($request->outcome() === ProjectStatus::Completed) {
            $completeProject->handle($project, $learning);
            $message = "Projeto «{$project->title}» concluído e arquivado.";
        } else {
            $abandonProject->handle($project, $learning);
            $message = "Projeto «{$project->title}» abandonado e arquivado.";
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => $message]);

        return to_route('dashboard');
    }
}
