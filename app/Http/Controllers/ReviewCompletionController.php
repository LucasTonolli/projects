<?php

namespace App\Http\Controllers;

use App\Actions\Reviews\CompleteReview;
use App\Exceptions\InvalidTransitionException;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewCompletionController extends Controller
{
    /**
     * "Concluir revisão": closes the open review and shows its summary.
     */
    public function store(CompleteReview $completeReview): RedirectResponse
    {
        $review = Review::query()->open()->latest('started_at')->first()
            ?? throw InvalidTransitionException::for('Não há revisão em andamento.');

        $completeReview->handle($review);

        return to_route('review.summary', $review);
    }
}
