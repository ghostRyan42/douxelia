<?php

namespace Douxelia\CommerceBot\Support;

/**
 * Un mot de la phrase de l'admin, sous ses deux formes : celle qu'il a tapée,
 * et celle qui sert aux comparaisons.
 */
final class Token
{
    public function __construct(
        public readonly string $raw,
        public readonly string $norm,
        /** Le mot est suivi d'une ponctuation : ce qui suit est un autre groupe. */
        public readonly bool $breaksAfter,
    ) {
    }

    public function isNumeric(): bool
    {
        return preg_match('/^\d[\d.,]*$/', $this->norm) === 1;
    }

    public function singular(): string
    {
        return Words::singular($this->norm);
    }
}
