<?php

namespace App\Http\Controllers;

use App\Http\Resources\ActivityResource;
use App\Http\Resources\NoteResource;
use App\Http\Resources\ProjectDetailResource;
use App\Http\Resources\ProjectSummaryResource;
use App\Http\Resources\ProjectTaskResource;
use App\Http\Resources\TagResource;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * "Projeto": header, tasks, notes and history (all tabs in one visit).
     */
    public function show(Request $request, Project $project): Response
    {
        $project->load(['nextTask', 'lastActivity', 'tasks']);

        [$doneTasks, $openTasks] = $project->tasks->partition(fn ($task): bool => $task->done);

        $notes = $project->notes()
            ->with('tags')
            ->latest('updated_at')
            ->latest('id')
            ->get();

        $history = $project->activities()
            ->latest('created_at')
            ->latest('id')
            ->get();

        return Inertia::render('Projects/Show', [
            'project' => ProjectDetailResource::make($project)->resolve($request),
            'openTasks' => ProjectTaskResource::collection($openTasks->values())->resolve($request),
            'doneTasks' => ProjectTaskResource::collection(
                $doneTasks->sortByDesc(fn ($task) => [$task->done_at?->getTimestamp(), $task->id])->values()
            )->resolve($request),
            'progress' => [
                'done' => $doneTasks->count(),
                'total' => $project->tasks->count(),
            ],
            'notes' => NoteResource::collection($notes)->resolve($request),
            'history' => ActivityResource::collection($history)->resolve($request),
            'tags' => TagResource::collection(Tag::query()->orderBy('name')->get())->resolve($request),
            'activeProject' => ProjectSummaryResource::forActiveProject(except: $project)?->resolve($request),
        ]);
    }
}
