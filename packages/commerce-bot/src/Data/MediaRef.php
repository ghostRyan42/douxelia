<?php

namespace Douxelia\CommerceBot\Data;

/**
 * Une image déjà rangée par l'hôte, référencée par le chemin qu'il a choisi.
 */
final class MediaRef
{
    public function __construct(
        public readonly string $path,
        public readonly bool $isMain = false,
    ) {
    }

    public function asMain(): self
    {
        return new self($this->path, true);
    }
}
