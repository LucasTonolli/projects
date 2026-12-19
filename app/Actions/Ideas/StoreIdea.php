<?php

namespace App\Actions\Ideas;

use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Idea;
use Illuminate\Support\Facades\DB;

class StoreIdea
{
    /**
     * inbox → stored. Starts the 90-day clock (stored_at).
     */
    public function handle(Idea $idea): Idea
    {
        if ($idea->status !== IdeaStatus::Inbox) {
            throw InvalidTransitionException::for('Só uma ideia da caixa de entrada pode ser guardada.');
        }

        return DB::transaction(function () use ($idea): Idea {
            $idea->status = IdeaStatus::Stored;
            $idea->stored_at = now();
            $idea->save();

            $idea->recordActivity(ActivityType::IdeaStored);

            return $idea;
        });
    }
}
