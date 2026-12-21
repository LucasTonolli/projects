<?php

namespace App\Http\Controllers;

use App\Actions\Ideas\DiscardIdea;
use App\Http\Requests\DiscardIdeaRequest;
use App\Models\Idea;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class IdeaDiscardController extends Controller
{
    /**
     * "Descartar": inbox|stored → discarded, with the reason.
     */
    public function store(DiscardIdeaRequest $request, Idea $idea, DiscardIdea $discardIdea): RedirectResponse
    {
        $discardIdea->handle($idea, $request->string('discard_reason')->toString());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Ideia descartada.']);

        return back();
    }
}
