<?php

namespace App\Http\Controllers;

use App\Actions\Reviews\StartReview;
use App\Http\Resources\ActiveProjectResource;
use App\Http\Resources\IdeaListItemResource;
use App\Http\Resources\ProjectSummaryResource;
use App\Http\Resources\ReviewPausedProjectResource;
use App\Models\Idea;
use App\Models\Project;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReviewController extends Controller
{
    /**
     * Step 1, "Triar ideias": opens (or resumes) the review and shows the oldest
     * inbox idea. Decisions use the ideas routes and come back here.
     */
    public function triage(Request $request, StartReview $startReview): Response
    {
        $review = $startReview->handle();

        $idea = Idea::query()
            ->inbox()
            ->with('tags')
            ->oldest()
            ->oldest('id')
            ->first();

        $reviewed = $review->reviewedCount();
        $remaining = Idea::query()->inbox()->count();

        return Inertia::render('Review/Triage', [
            'review' => $this->reviewData($review),
            'idea' => $idea === null ? null : IdeaListItemResource::make($idea)->resolve($request),
            'position' => $idea === null ? null : $reviewed + 1,
            'total' => $reviewed + $remaining,
            'reviewed' => $reviewed,
            'remaining' => $remaining,
            'activeProject' => ProjectSummaryResource::forActiveProject()?->resolve($request),
        ]);
    }

    /**
     * Step 2, "Revisar o projeto": the active project and the paused ones to decide on.
     */
    public function project(Request $request): Response|RedirectResponse
    {
        $review = Review::query()->open()->latest('started_at')->first();

        if ($review === null) {
            return to_route('review.triage');
        }

        $pausedProjects = Project::query()
            ->paused()
            ->with('lastActivity')
            ->latest('updated_at')
            ->latest('id')
            ->get();

        return Inertia::render('Review/Project', [
            'review' => $this->reviewData($review),
            'activeProject' => $this->activeProject($request),
            'pausedProjects' => ReviewPausedProjectResource::collection($pausedProjects)->resolve($request),
        ]);
    }

    /**
     * Step 3, "Revisão concluída": the stored summary and where the active project stands.
     */
    public function summary(Request $request, Review $review): Response|RedirectResponse
    {
        if (! $review->isCompleted()) {
            return to_route('review.triage');
        }

        $stored = (int) $review->ideas_stored;
        $discarded = (int) $review->ideas_discarded;
        $promoted = (int) $review->ideas_promoted;

        return Inertia::render('Review/Summary', [
            'review' => $this->reviewData($review),
            'summary' => [
                'triaged' => $stored + $discarded + $promoted,
                'stored' => $stored,
                'discarded' => $discarded,
                'promoted' => $promoted,
            ],
            'activeProject' => $this->activeProject($request),
        ]);
    }

    /**
     * @return array{id: int, startedAt: string, completedAt: string|null}
     */
    private function reviewData(Review $review): array
    {
        return [
            'id' => $review->id,
            'startedAt' => $review->started_at->toIso8601String(),
            'completedAt' => $review->completed_at?->toIso8601String(),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function activeProject(Request $request): ?array
    {
        $project = Project::query()
            ->active()
            ->withTaskProgress()
            ->with(['nextTask', 'lastActivity'])
            ->latest('updated_at')
            ->first();

        return $project === null ? null : ActiveProjectResource::make($project)->resolve($request);
    }
}
