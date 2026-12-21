<?php

namespace App\Http\Resources;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Contract: Tag in resources/js/types/hub.ts.
 *
 * @mixin Tag
 */
class TagResource extends JsonResource
{
    /**
     * @return array{id: int, name: string, color: string}
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'color' => $this->color,
        ];
    }
}
