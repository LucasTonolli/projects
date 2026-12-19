<?php

namespace App\Actions\Notes;

use App\Enums\ActivityType;
use App\Models\Idea;
use App\Models\Note;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class CreateNote
{
    use ValidatesNote;

    /**
     * @param  array{title?: string|null, content?: string|null, type?: string|null, tag_ids?: list<int>}  $input
     */
    public function handle(Project|Idea $notable, array $input): Note
    {
        $data = $this->validateNote($input);

        return DB::transaction(function () use ($notable, $data): Note {
            /** @var Note $note */
            $note = $notable->notes()->create([
                'title' => trim($data['title']),
                'content' => $data['content'],
                'type' => $data['type'],
            ]);

            $note->tags()->sync($data['tag_ids'] ?? []);

            $notable->recordActivity(ActivityType::NoteCreated, $note->title);

            return $note;
        });
    }
}
