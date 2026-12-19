<?php

namespace App\Enums;

enum IdeaStatus: string
{
    case Inbox = 'inbox';
    case Stored = 'stored';
    case Discarded = 'discarded';
    case Promoted = 'promoted';

    public function label(): string
    {
        return match ($this) {
            self::Inbox => 'Caixa de entrada',
            self::Stored => 'Guardada',
            self::Discarded => 'Descartada',
            self::Promoted => 'Promovida',
        };
    }

    /**
     * Whether the idea is still waiting for a decision (can be discarded or promoted).
     */
    public function isOpen(): bool
    {
        return in_array($this, [self::Inbox, self::Stored], true);
    }
}
