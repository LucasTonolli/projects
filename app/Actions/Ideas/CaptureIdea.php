<?php

namespace App\Actions\Ideas;

use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Models\Idea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CaptureIdea
{
    /**
     * Create an idea in the inbox. Only the title is required.
     *
     * @param  array{title?: string|null, summary?: string|null, excitement?: int|null, tag_ids?: list<int>}  $input
     */
    public function handle(array $input): Idea
    {
        $data = Validator::make($input, [
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:5000'],
            'excitement' => ['nullable', 'integer', 'between:1,3'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ], [
            'title.required' => 'O título é obrigatório.',
            'title.max' => 'O título deve ter no máximo 255 caracteres.',
            'summary.max' => 'O resumo deve ter no máximo 5000 caracteres.',
            'excitement.integer' => 'A empolgação deve ser de 1 a 3.',
            'excitement.between' => 'A empolgação deve ser de 1 a 3.',
            'tag_ids.*.exists' => 'Tag inválida.',
        ])->validate();

        return DB::transaction(function () use ($data): Idea {
            $idea = new Idea([
                'title' => trim($data['title']),
                'summary' => $data['summary'] ?? null,
                'excitement' => $data['excitement'] ?? null,
            ]);
            $idea->status = IdeaStatus::Inbox;
            $idea->save();

            $idea->tags()->sync($data['tag_ids'] ?? []);

            $idea->recordActivity(ActivityType::IdeaCaptured);

            return $idea;
        });
    }
}
