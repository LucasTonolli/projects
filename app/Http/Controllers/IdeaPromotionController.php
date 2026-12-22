<?php

namespace App\Http\Controllers;

use App\Actions\Ideas\PromoteIdea;
use App\Enums\ProjectStatus;
use App\Exceptions\InvalidTransitionException;
use App\Http\Requests\PromoteIdeaRequest;
use App\Http\Resources\ProjectSummaryResource;
use App\Models\Idea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IdeaPromotionController extends Controller
{
    /**
     * "Promover a projeto" as a page (mobile). Desktop uses a dialog on Ideas/Index.
     */
    public function create(Request $request, Idea $idea): Response
    {
        if (! $idea->status->isOpen()) {
            throw InvalidTransitionException::for('Só uma ideia na caixa de entrada ou guardada pode ser promovida.');
        }

        return Inertia::render('Ideas/Promote', [
            'idea' => ['id' => $idea->id, 'title' => $idea->title],
            'activeProject' => ProjectSummaryResource::forActiveProject()?->resolve($request),
        ]);
    }

    /**
     * inbox|stored → promoted. With the active limit reached, the mode decides:
     * create as paused or pause the current one. Goes back to the Ideas page,
     * or to the weekly review triage with return_to=review.
     */
    public function store(PromoteIdeaRequest $request, Idea $idea, PromoteIdea $promoteIdea): RedirectResponse
    {
        $project = $promoteIdea->handle($idea, $request->projectInput(), $request->mode());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $project->status === ProjectStatus::Paused
                ? "Projeto «{$project->title}» criado como pausado."
                : "Projeto «{$project->title}» criado e ativo.",
        ]);

        return to_route($request->returnsToReview() ? 'review.triage' : 'ideas.index');
    }
}
