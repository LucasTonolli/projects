<?php

namespace App\Http\Controllers;

use App\Actions\Ideas\CaptureIdea;
use App\Http\Requests\IdeaIndexRequest;
use App\Http\Requests\StoreIdeaRequest;
use App\Http\Resources\IdeaListItemResource;
use App\Http\Resources\ProjectSummaryResource;
use App\Http\Resources\TagResource;
use App\Models\Idea;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class IdeaController extends Controller
{
    /**
     * "Ideias": the inbox queue (newest first) and the stored ideas, filtered by tag and excitement.
     */
    public function index(IdeaIndexRequest $request): Response
    {
        $filters = $request->filters();

        $inbox = Idea::query()
            ->inbox()
            ->with('tags')
            ->latest()
            ->latest('id')
            ->get();

        $stored = Idea::query()
            ->stored()
            ->with('tags')
            ->when($filters['tag'], fn (Builder $query, int $tagId) => $query->whereHas('tags', fn (Builder $tags) => $tags->whereKey($tagId)))
            ->when($filters['excitement'], fn (Builder $query, int $excitement) => $query->where('excitement', $excitement))
            ->latest('stored_at')
            ->latest('id')
            ->get();

        $storedTags = Tag::query()
            ->whereHas('ideas', fn (Builder $ideas) => $ideas->stored())
            ->orderBy('name')
            ->get();

        return Inertia::render('Ideas/Index', [
            'inbox' => IdeaListItemResource::collection($inbox)->resolve($request),
            'stored' => IdeaListItemResource::collection($stored)->resolve($request),
            'storedCount' => Idea::query()->stored()->count(),
            'filters' => $filters,
            'tags' => TagResource::collection($storedTags)->resolve($request),
            'activeProject' => ProjectSummaryResource::forActiveProject()?->resolve($request),
        ]);
    }

    /**
     * Quick capture: save the idea to the inbox and stay on the current page.
     */
    public function store(StoreIdeaRequest $request, CaptureIdea $captureIdea): RedirectResponse
    {
        $captureIdea->handle($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Ideia capturada na caixa de entrada.']);

        return back();
    }
}
