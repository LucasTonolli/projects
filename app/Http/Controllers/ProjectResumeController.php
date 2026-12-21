<?php

namespace App\Http\Controllers;

use App\Actions\Projects\ResumeProject;
use App\Enums\ProjectStatus;
use App\Http\Requests\ResumeProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ProjectResumeController extends Controller
{
    /**
     * "Retomar": paused → active. With the limit reached, the current active
     * project swaps places and becomes paused.
     */
    public function store(ResumeProjectRequest $request, Project $project, ResumeProject $resumeProject): RedirectResponse
    {
        $previouslyActive = Project::query()->active()->get();

        $resumeProject->handle($project, replacingPauseReason: $request->validated('pause_reason'));

        $swapped = $previouslyActive->first(fn (Project $active): bool => $active->fresh()?->status === ProjectStatus::Paused);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $swapped === null
                ? "Projeto «{$project->title}» retomado."
                : "Projeto «{$project->title}» retomado. «{$swapped->title}» foi pausado.",
        ]);

        return back();
    }
}
