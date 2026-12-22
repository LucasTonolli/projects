<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: ReviewPausedProject in resources/js/types/pages/review.ts.
 * Expects the lastActivity relation to be loaded.
 *
 * @mixin Project
 */
class ReviewPausedProjectResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, pauseReason: string|null, lastActivityAt: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'pauseReason' => $this->pause_reason,
            'lastActivityAt' => $this->lastActivity?->created_at->toIso8601String(),
        ];
    }
}
