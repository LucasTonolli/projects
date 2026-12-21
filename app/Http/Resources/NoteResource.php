<?php

namespace App\Http\Resources;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * Contract: ProjectNote in resources/js/types/pages/projects.ts.
 * Expects the tags relation to be loaded.
 *
 * @mixin Note
 */
class NoteResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, type: string, tags: array<int, mixed>, content: string, contentHtml: string, updatedAt: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type->value,
            'tags' => TagResource::collection($this->tags)->resolve($request),
            'content' => $this->content,
            'contentHtml' => Str::markdown($this->content, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
