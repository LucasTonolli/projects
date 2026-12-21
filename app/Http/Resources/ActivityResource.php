<?php

namespace App\Http\Resources;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: ProjectActivity in resources/js/types/pages/projects.ts.
 *
 * @mixin Activity
 */
class ActivityResource extends JsonResource
{
    /**
     * @return array{id: int, type: string, label: string, description: string|null, createdAt: string}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'label' => $this->type->label(),
            'description' => $this->description,
            'createdAt' => $this->created_at->toIso8601String(),
        ];
    }
}
