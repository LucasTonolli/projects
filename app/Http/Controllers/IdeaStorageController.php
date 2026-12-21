<?php

namespace App\Http\Controllers;

use App\Actions\Ideas\StoreIdea;
use App\Models\Idea;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class IdeaStorageController extends Controller
{
    /**
     * "Guardar": inbox → stored.
     */
    public function store(Idea $idea, StoreIdea $storeIdea): RedirectResponse
    {
        $storeIdea->handle($idea);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Ideia guardada.']);

        return back();
    }
}
