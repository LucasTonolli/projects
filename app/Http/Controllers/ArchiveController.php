<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Http\Requests\ArchiveIndexRequest;
use App\Http\Resources\ArchivedProjectResource;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class ArchiveController extends Controller
{
    /**
     * "Arquivo": completed and abandoned projects, most recently ended first.
     */
    public function index(ArchiveIndexRequest $request): Response
    {
        $outcome = $request->outcome();

        $projects = Project::query()
            ->archived()
            ->when($outcome, fn ($query, ProjectStatus $status) => $query->where('status', $status))
            ->latest('ended_at')
            ->latest('id')
            ->get();

        /** @var array<string, int> $countsByStatus */
        $countsByStatus = Project::query()
            ->archived()
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $completed = (int) ($countsByStatus[ProjectStatus::Completed->value] ?? 0);
        $abandoned = (int) ($countsByStatus[ProjectStatus::Abandoned->value] ?? 0);

        return Inertia::render('Archive/Index', [
            'projects' => ArchivedProjectResource::collection($projects)->resolve($request),
            'filter' => $outcome?->value,
            'counts' => [
                'all' => $completed + $abandoned,
                'completed' => $completed,
                'abandoned' => $abandoned,
            ],
        ]);
    }
}
