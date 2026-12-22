<?php

namespace App\Http\Resources;

use App\Models\Idea;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: DecidedIdea in resources/js/types/pages/ideas.ts.
 * Expects the tags and project relations loaded and the decided_at aggregate.
 *
 * @mixin Idea
 */
class DecidedIdeaResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, status: string, excitement: int|null, tags: array<int, mixed>, capturedAt: string|null, decidedAt: string|null, discardReason: string|null, project: array{id: int, title: string, status: string}|null}
     */
    public function toArray(Request $request): array
    {
        $decidedAt = $this->resource->getAttribute('decided_at');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status->value,
            'excitement' => $this->excitement,
            'tags' => TagResource::collection($this->tags)->resolve($request),
            'capturedAt' => $this->created_at?->toIso8601String(),
            'decidedAt' => $decidedAt === null ? null : CarbonImmutable::parse($decidedAt)->toIso8601String(),
            'discardReason' => $this->discard_reason,
            'project' => $this->project === null ? null : [
                'id' => $this->project->id,
                'title' => $this->project->title,
                'status' => $this->project->status->value,
            ],
        ];
    }
}
