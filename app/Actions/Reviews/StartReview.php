<?php

namespace App\Actions\Reviews;

use App\Models\Review;
use Illuminate\Support\Facades\DB;

class StartReview
{
    /**
     * Open a weekly review, or resume the one still open.
     */
    public function handle(): Review
    {
        return DB::transaction(function (): Review {
            $open = Review::query()->open()->lockForUpdate()->latest('started_at')->first();

            if ($open !== null) {
                return $open;
            }

            $review = new Review;
            $review->started_at = now();
            $review->save();

            return $review;
        });
    }
}
