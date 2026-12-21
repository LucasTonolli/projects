<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: ProjectDetail in resources/js/types/pages/projects.ts.
 *
 * Expects the nextTask and lastActivity relations loaded (used by health).
 *
 * @mixin Project
 */
class ProjectDetailResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, status: string, health: string|null, goal: string, doneCriteria: string, clientName: string|null, targetDate: string|null, startedAt: string, endedAt: string|null, durationInDays: int|null, learning: string|null, pauseReason: string|null}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status->value,
            'health' => $this->health?->value,
            'goal' => $this->goal,
            'doneCriteria' => $this->done_criteria,
            'clientName' => $this->client_name,
            'targetDate' => $this->target_date?->toDateString(),
            'startedAt' => $this->started_at->toIso8601String(),
            'endedAt' => $this->ended_at?->toIso8601String(),
            'durationInDays' => $this->duration_in_days,
            'learning' => $this->learning,
            'pauseReason' => $this->pause_reason,
        ];
    }
}
