<?php

namespace App\Http\Controllers;

use App\Http\Resources\ActiveProjectResource;
use App\Http\Resources\PausedProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the active project (with health, next step and progress) and the paused ones.
     */
    public function __invoke(Request $request): Response
    {
        $activeProject = Project::query()
            ->active()
            ->withTaskProgress()
            ->with(['nextTask', 'lastActivity'])
            ->latest('updated_at')
            ->first();

        $pausedProjects = Project::query()
            ->paused()
            ->latest('updated_at')
            ->get();

        return Inertia::render('Dashboard/Index', [
            'activeProject' => $activeProject === null
                ? null
                : (new ActiveProjectResource($activeProject))->resolve($request),
            'pausedProjects' => PausedProjectResource::collection($pausedProjects)->resolve($request),
        ]);
    }
}
