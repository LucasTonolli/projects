<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: DashboardActiveProject in resources/js/types/pages/dashboard.ts.
 *
 * Expects the project loaded with withTaskProgress() and the nextTask and
 * lastActivity relations, so no extra queries are made.
 *
 * @mixin Project
 */
class ActiveProjectResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, goal: string, health: string|null, nextTask: array{id: int, title: string}|null, progress: array{done: int, total: int}}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'goal' => $this->goal,
            'health' => $this->health?->value,
            'nextTask' => $this->nextTask === null ? null : [
                'id' => $this->nextTask->id,
                'title' => $this->nextTask->title,
            ],
            'progress' => $this->task_progress,
        ];
    }
}
