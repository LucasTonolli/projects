<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: ProjectListItem in resources/js/types/pages/projects.ts.
 *
 * Expects the project loaded with withTaskProgress() and the nextTask and
 * lastActivity relations, so no extra queries are made.
 *
 * @mixin Project
 */
class ProjectListItemResource extends JsonResource
{
    /**
     * @return array{id: int, title: string, status: string, health: string|null, goal: string, clientName: string|null, nextTask: array{id: int, title: string}|null, progress: array{done: int, total: int}, targetDate: string|null, startedAt: string, endedAt: string|null, lastActivityAt: string|null}
     */
    public function toArray(Request $request): array
    {
        $nextTask = $this->status->isArchived() ? null : $this->nextTask;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status->value,
            'health' => $this->health?->value,
            'goal' => $this->goal,
            'clientName' => $this->client_name,
            'nextTask' => $nextTask === null ? null : [
                'id' => $nextTask->id,
                'title' => $nextTask->title,
            ],
            'progress' => $this->task_progress,
            'targetDate' => $this->target_date?->toDateString(),
            'startedAt' => $this->started_at->toIso8601String(),
            'endedAt' => $this->ended_at?->toIso8601String(),
            'lastActivityAt' => $this->lastActivity?->created_at->toIso8601String(),
        ];
    }
}
