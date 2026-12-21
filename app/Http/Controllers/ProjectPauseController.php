<?php

namespace App\Http\Controllers;

use App\Actions\Projects\PauseProject;
use App\Http\Requests\PauseProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ProjectPauseController extends Controller
{
    /**
     * "Pausar": active → paused, with a one-line reason.
     */
    public function store(PauseProjectRequest $request, Project $project, PauseProject $pauseProject): RedirectResponse
    {
        $pauseProject->handle($project, $request->string('pause_reason')->toString());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Projeto pausado.']);

        return back();
    }
}
