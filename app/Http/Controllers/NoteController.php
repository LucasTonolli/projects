<?php

namespace App\Http\Controllers;

use App\Actions\Notes\CreateNote;
use App\Actions\Notes\UpdateNote;
use App\Http\Requests\NoteRequest;
use App\Models\Note;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class NoteController extends Controller
{
    /**
     * New note on the project ("Notas" tab).
     */
    public function store(NoteRequest $request, Project $project, CreateNote $createNote): RedirectResponse
    {
        $createNote->handle($project, $request->noteInput());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Nota criada.']);

        return back();
    }

    /**
     * "Editar Markdown".
     */
    public function update(NoteRequest $request, Note $note, UpdateNote $updateNote): RedirectResponse
    {
        $updateNote->handle($note, $request->noteInput());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Nota atualizada.']);

        return back();
    }
}
