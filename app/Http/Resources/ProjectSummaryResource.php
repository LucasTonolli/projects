<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: ActiveProjectSummary in resources/js/types/hub.ts.
 *
 * @mixin Project
 */
class ProjectSummaryResource extends JsonResource
{
    /**
     * @return array{id: int, title: string}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
        ];
    }

    /**
     * The active project shown in the promotion/resume warning, or null.
     * $except leaves out the project being viewed.
     */
    public static function forActiveProject(?Project $except = null): ?self
    {
        $project = Project::query()
            ->active()
            ->when($except, fn ($query, Project $project) => $query->whereKeyNot($project->getKey()))
            ->latest('updated_at')
            ->first();

        return $project === null ? null : new self($project);
    }
}
