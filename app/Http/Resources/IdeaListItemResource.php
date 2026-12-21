<?php

namespace App\Http\Resources;

use App\Models\Idea;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: IdeaListItem in resources/js/types/pages/ideas.ts.
 * Expects the tags relation to be loaded.
 *
 * @mixin Idea
 */
class IdeaListItemResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, excitement: int|null, tags: array<int, mixed>, capturedAt: string|null, storedAt: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'excitement' => $this->excitement,
            'tags' => TagResource::collection($this->tags)->resolve($request),
            'capturedAt' => $this->created_at?->toIso8601String(),
            'storedAt' => $this->stored_at?->toIso8601String(),
        ];
    }
}
