<?php

namespace App\Concerns;

use App\Enums\ActivityType;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Activities are recorded explicitly by the Actions (never by observers),
 * so each relevant change produces exactly the events the Action decides.
 */
trait RecordsActivity
{
    /**
     * @return MorphMany<Activity, $this>
     */
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    /**
     * @return MorphOne<Activity, $this>
     */
    public function lastActivity(): MorphOne
    {
        return $this->morphOne(Activity::class, 'subject')->latestOfMany('created_at');
    }

    public function recordActivity(ActivityType $type, ?string $description = null): Activity
    {
        $activity = $this->activities()->create([
            'type' => $type,
            'description' => $description,
        ]);

        $this->unsetRelation('lastActivity');

        return $activity;
    }
}
