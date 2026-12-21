<?php

namespace App\Http\Resources;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: ProjectTask in resources/js/types/pages/projects.ts.
 *
 * @mixin Task
 */
class ProjectTaskResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, doneAt: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'doneAt' => $this->done_at?->toIso8601String(),
        ];
    }
}
