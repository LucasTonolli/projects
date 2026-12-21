<?php

namespace App\Http\Resources;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: DashboardPausedProject in resources/js/types/pages/dashboard.ts.
 *
 * @mixin Project
 */
class PausedProjectResource extends JsonResource
{
    /**
     * @return array{id: int, title: string}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
        ];
    }
}
