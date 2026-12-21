<?php

namespace App\Http\Controllers;

use App\Actions\Ideas\CaptureIdea;
use App\Http\Requests\StoreIdeaRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class IdeaController extends Controller
{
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
