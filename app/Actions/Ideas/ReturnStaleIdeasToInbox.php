<?php

namespace App\Actions\Ideas;

use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Models\Idea;
use Illuminate\Support\Facades\DB;

class ReturnStaleIdeasToInbox
{
    /**
     * stored → inbox for ideas stored longer than config('hub.stale_stored_idea_days').
     *
     * @return int Number of ideas returned to the inbox.
     */
    public function handle(): int
    {
        $days = (int) config('hub.stale_stored_idea_days');
        $returned = 0;

        Idea::query()->staleStored()->lazyById()->each(function (Idea $idea) use ($days, &$returned): void {
            DB::transaction(function () use ($idea, $days): void {
                $idea->status = IdeaStatus::Inbox;
                $idea->stored_at = null;
                $idea->save();

                $idea->recordActivity(ActivityType::IdeaReturnedToInbox, "Guardada há mais de {$days} dias.");
            });

            $returned++;
        });

        return $returned;
    }
}
