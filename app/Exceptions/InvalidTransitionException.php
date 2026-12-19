<?php

namespace App\Exceptions;

use DomainException;

/**
 * Thrown when an Action is asked for a state change the current status does not allow.
 */
class InvalidTransitionException extends DomainException
{
    public static function for(string $message): self
    {
        return new self($message);
    }
}
