<?php

namespace App\Enums;

enum ActivityType: string
{
    case IdeaCaptured = 'idea_captured';
    case IdeaStored = 'idea_stored';
    case IdeaDiscarded = 'idea_discarded';
    case IdeaPromoted = 'idea_promoted';
    case IdeaReturnedToInbox = 'idea_returned_to_inbox';
    case ProjectCreated = 'project_created';
    case ProjectActivated = 'project_activated';
    case ProjectPaused = 'project_paused';
    case ProjectResumed = 'project_resumed';
    case ProjectCompleted = 'project_completed';
    case ProjectAbandoned = 'project_abandoned';
    case TaskAdded = 'task_added';
    case TaskCompleted = 'task_completed';
    case TaskReopened = 'task_reopened';
    case NoteCreated = 'note_created';
    case NoteUpdated = 'note_updated';

    public function label(): string
    {
        return match ($this) {
            self::IdeaCaptured => 'Ideia capturada',
            self::IdeaStored => 'Ideia guardada',
            self::IdeaDiscarded => 'Ideia descartada',
            self::IdeaPromoted => 'Ideia promovida',
            self::IdeaReturnedToInbox => 'Ideia voltou para a caixa de entrada',
            self::ProjectCreated => 'Projeto criado',
            self::ProjectActivated => 'Projeto ativado',
            self::ProjectPaused => 'Projeto pausado',
            self::ProjectResumed => 'Projeto retomado',
            self::ProjectCompleted => 'Projeto concluído',
            self::ProjectAbandoned => 'Projeto abandonado',
            self::TaskAdded => 'Tarefa adicionada',
            self::TaskCompleted => 'Tarefa concluída',
            self::TaskReopened => 'Tarefa reaberta',
            self::NoteCreated => 'Nota criada',
            self::NoteUpdated => 'Nota editada',
        };
    }
}
