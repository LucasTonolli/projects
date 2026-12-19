<?php

namespace App\Enums;

enum NoteType: string
{
    case Decision = 'decision';
    case Spec = 'spec';
    case Reference = 'reference';
    case Journal = 'journal';

    public function label(): string
    {
        return match ($this) {
            self::Decision => 'Decisão',
            self::Spec => 'Especificação',
            self::Reference => 'Referência',
            self::Journal => 'Diário',
        };
    }
}
