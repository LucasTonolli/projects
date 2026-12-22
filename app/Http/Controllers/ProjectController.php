<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Http\Requests\ProjectIndexRequest;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\NoteResource;
use App\Http\Resources\ProjectDetailResource;
use App\Http\Resources\ProjectListItemResource;
use App\Http\Resources\ProjectSummaryResource;
use App\Http\Resources\ProjectTaskResource;
use App\Http\Resources\TagResource;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Every project: the active one first, then the paused, then the ended ones;
     * most recent activity first inside each group.
     */
    public function index(ProjectIndexRequest $request): Response
    {
        $filters = $request->filters();

        $projects = Project::query()
            ->withTaskProgress()
            ->withMax('activities', 'created_at')
            ->with(['nextTask', 'lastActivity'])
            ->when($filters['status'], fn (Builder $query, ProjectStatus $status) => $query->where('status', $status))
            ->when($filters['search'], fn (Builder $query, string $search) => $query->where(
                fn (Builder $matches) => $matches
                    ->whereLike('title', "%{$search}%")
                    ->orWhereLike('client_name', "%{$search}%"),
            ))
            ->orderByRaw('case status when ? then 0 when ? then 1 else 2 end', [
                ProjectStatus::Active->value,
                ProjectStatus::Paused->value,
            ])
            ->orderByDesc('activities_max_created_at')
            ->orderByDesc('id')
            ->get();

        /** @var array<string, int> $countsByStatus */
        $countsByStatus = Project::query()
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $counts = ['all' => 0];

        foreach (ProjectStatus::cases() as $status) {
            $counts[$status->value] = (int) ($countsByStatus[$status->value] ?? 0);
            $counts['all'] += $counts[$status->value];
        }

        return Inertia::render('Projects/Index', [
            'projects' => ProjectListItemResource::collection($projects)->resolve($request),
            'filters' => [
                'status' => $filters['status']?->value,
                'search' => $filters['search'],
            ],
            'counts' => $counts,
        ]);
    }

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
