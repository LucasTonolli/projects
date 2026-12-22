<?php

namespace App\Models;

use App\Enums\ActivityType;
use Carbon\CarbonImmutable;
use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Weekly review ("Revisão semanal"). Opened and completed only through the
 * Actions in app/Actions/Reviews; the idea counts are stored on completion.
 *
 * @property int $id
 * @property CarbonImmutable $started_at
 * @property CarbonImmutable|null $completed_at
 * @property int|null $ideas_stored
 * @property int|null $ideas_discarded
 * @property int|null $ideas_promoted
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'ideas_stored' => 'integer',
            'ideas_discarded' => 'integer',
            'ideas_promoted' => 'integer',
        ];
    }

    /**
     * @param  Builder<Review>  $query
     */
    #[Scope]
    protected function open(Builder $query): void
    {
        $query->whereNull('completed_at');
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * Ideas decided since the review started (until it was completed), by their
     * latest decision: an idea stored and then promoted counts once, as promoted.
     *
     * @return array{stored: int, discarded: int, promoted: int}
     */
    public function ideaDecisions(): array
    {
        $latestPerIdea = Activity::query()
            ->where('subject_type', (new Idea)->getMorphClass())
            ->whereIn('type', [ActivityType::IdeaStored, ActivityType::IdeaDiscarded, ActivityType::IdeaPromoted])
            ->where('created_at', '>=', $this->started_at)
            ->when($this->completed_at, fn (Builder $query, CarbonImmutable $completedAt) => $query->where('created_at', '<=', $completedAt))
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['subject_id', 'type'])
            ->keyBy('subject_id');

        $counts = ['stored' => 0, 'discarded' => 0, 'promoted' => 0];

        foreach ($latestPerIdea as $activity) {
            match ($activity->type) {
                ActivityType::IdeaStored => $counts['stored']++,
                ActivityType::IdeaDiscarded => $counts['discarded']++,
                ActivityType::IdeaPromoted => $counts['promoted']++,
                default => null,
            };
        }

        return $counts;
    }

    /**
     * Ideas decided during the review ("1 revisada").
     */
    public function reviewedCount(): int
    {
        return array_sum($this->ideaDecisions());
    }
}
