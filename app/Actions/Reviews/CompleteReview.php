<?php

namespace App\Actions\Reviews;

use App\Exceptions\InvalidTransitionException;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class CompleteReview
{
    /**
     * "Concluir revisão": stores the ideas decided during the review and closes it.
     */
    public function handle(Review $review): Review
    {
        if ($review->isCompleted()) {
            throw InvalidTransitionException::for('Esta revisão já foi concluída.');
        }

        return DB::transaction(function () use ($review): Review {
            $review->completed_at = now();
            $decisions = $review->ideaDecisions();

            $review->ideas_stored = $decisions['stored'];
            $review->ideas_discarded = $decisions['discarded'];
            $review->ideas_promoted = $decisions['promoted'];
            $review->save();

            return $review;
        });
    }
}
