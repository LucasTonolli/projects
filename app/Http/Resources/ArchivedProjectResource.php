<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: ArchivedProject in resources/js/types/pages/archive.ts.
 * Only for completed or abandoned projects (ended_at and learning are set).
 *
 * @mixin Project
 */
class ArchivedProjectResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, status: string, durationInDays: int|null, startedAt: string, endedAt: string|null, learning: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status->value,
            'durationInDays' => $this->duration_in_days,
            'startedAt' => $this->started_at->toIso8601String(),
            'endedAt' => $this->ended_at?->toIso8601String(),
            'learning' => $this->learning,
        ];
    }
}
