<?php

namespace App\Actions\Notes;

use App\Enums\ActivityType;
use App\Models\Note;
use Illuminate\Support\Facades\DB;

class UpdateNote
{
    use ValidatesNote;

    /**
     * @param  array{title?: string|null, content?: string|null, type?: string|null, tag_ids?: list<int>}  $input
     */
    public function handle(Note $note, array $input): Note
    {
        $data = $this->validateNote($input);

        return DB::transaction(function () use ($note, $data): Note {
            $note->update([
                'title' => trim($data['title']),
                'content' => $data['content'],
                'type' => $data['type'],
            ]);

            if (array_key_exists('tag_ids', $data)) {
                $note->tags()->sync($data['tag_ids']);
            }

            $note->notable->recordActivity(ActivityType::NoteUpdated, $note->title);

            return $note;
        });
    }
}
