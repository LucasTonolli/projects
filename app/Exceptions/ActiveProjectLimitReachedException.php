<?php

namespace App\Exceptions;

use DomainException;

/**
 * Thrown instead of silently exceeding config('hub.max_active_projects').
 * The caller must offer: pause an active project or keep the new one paused.
 */
class ActiveProjectLimitReachedException extends DomainException
{
    public static function make(int $limit): self
    {
        return new self($limit === 1
            ? 'Já existe um projeto ativo. Pause o atual ou mantenha este como pausado.'
            : "O limite de {$limit} projetos ativos foi atingido. Pause um deles ou mantenha este como pausado.");
    }
}
