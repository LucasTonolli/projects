<?php

namespace App\Enums;

enum ProjectHealth: string
{
    case Overdue = 'overdue';
    case NoNextStep = 'no_next_step';
    case Cooling = 'cooling';
    case OnTrack = 'on_track';

    public function label(): string
    {
        return match ($this) {
            self::Overdue => 'Atrasado',
            self::NoNextStep => 'Sem próximo passo',
            self::Cooling => 'Esfriando',
            self::OnTrack => 'Em dia',
        };
    }
}
