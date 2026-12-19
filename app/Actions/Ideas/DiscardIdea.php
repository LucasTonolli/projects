<?php

namespace App\Actions\Ideas;

use App\Enums\ActivityType;
use App\Enums\IdeaStatus;
use App\Exceptions\InvalidTransitionException;
use App\Models\Idea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DiscardIdea
{
    /**
     * inbox|stored → discarded. Requires the discard reason.
     */
    public function handle(Idea $idea, ?string $reason): Idea
    {
        Validator::make(
            ['discard_reason' => $reason],
            ['discard_reason' => ['required', 'string', 'max:255']],
            [
                'discard_reason.required' => 'Informe o motivo do descarte.',
                'discard_reason.max' => 'O motivo do descarte deve ter no máximo 255 caracteres.',
            ],
        )->validate();

        if (! $idea->status->isOpen()) {
            throw InvalidTransitionException::for('Só uma ideia na caixa de entrada ou guardada pode ser descartada.');
        }

        return DB::transaction(function () use ($idea, $reason): Idea {
            $idea->status = IdeaStatus::Discarded;
            $idea->discard_reason = trim((string) $reason);
            $idea->save();

            $idea->recordActivity(ActivityType::IdeaDiscarded, $idea->discard_reason);

            return $idea;
        });
    }
}
