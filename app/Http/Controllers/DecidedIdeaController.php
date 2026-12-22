<?php

namespace App\Http\Controllers;

use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Http\Requests\DecidedIdeasRequest;
use App\Http\Resources\DecidedIdeaResource;
use App\Models\Idea;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class DecidedIdeaController extends Controller
{
    /**
     * "Descartadas e promovidas": decided ideas, most recently decided first.
     */
    public function index(DecidedIdeasRequest $request): Response
    {
        $status = $request->status();
        $decided = [IdeaStatus::Discarded, IdeaStatus::Promoted];

        $ideas = Idea::query()
            ->whereIn('status', $status === null ? $decided : [$status])
            ->with(['tags', 'project'])
            ->withMax([
                'activities as decided_at' => fn (Builder $activities) => $activities
                    ->whereIn('type', [ActivityType::IdeaDiscarded, ActivityType::IdeaPromoted]),
            ], 'created_at')
            ->orderByDesc('decided_at')
            ->orderByDesc('id')
            ->get();

        /** @var array<string, int> $countsByStatus */
        $countsByStatus = Idea::query()
            ->whereIn('status', $decided)
            ->toBase()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $discarded = (int) ($countsByStatus[IdeaStatus::Discarded->value] ?? 0);
        $promoted = (int) ($countsByStatus[IdeaStatus::Promoted->value] ?? 0);

        return Inertia::render('Ideas/Decided', [
            'ideas' => DecidedIdeaResource::collection($ideas)->resolve($request),
            'filter' => $status?->value,
            'counts' => [
                'all' => $discarded + $promoted,
                'discarded' => $discarded,
                'promoted' => $promoted,
            ],
        ]);
    }
}
