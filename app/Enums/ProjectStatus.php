<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Active = 'active';
    case Paused = 'paused';
    case Completed = 'completed';
    case Abandoned = 'abandoned';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Ativo',
            self::Paused => 'Pausado',
            self::Completed => 'Concluído',
            self::Abandoned => 'Abandonado',
        };
    }

    /**
     * Whether the project has ended and belongs to the archive.
     */
    public function isArchived(): bool
    {
        return in_array($this, [self::Completed, self::Abandoned], true);
    }
}
