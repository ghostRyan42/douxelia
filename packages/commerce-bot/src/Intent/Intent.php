<?php

namespace Douxelia\CommerceBot\Intent;

/**
 * Une phrase libre, comprise.
 *
 * `values` ne fait que **pré-remplir** : ce qui manque est demandé par le
 * questionnaire guidé, et la validation finale reste identique. Rien de ce qui
 * se trouve ici n'est écrit en base sans passage par l'admin.
 */
final class Intent
{
    /**
     * @param  array<string, mixed>  $values  Clés du schéma de l'hôte.
     */
    public function __construct(
        public readonly IntentKind $kind,
        public readonly array $values = [],
        public readonly ?string $query = null,
        public readonly ?int $days = null,
    ) {
    }

    public function withValues(array $values): self
    {
        return new self($this->kind, [...$this->values, ...$values], $this->query, $this->days);
    }

    public function hasValues(): bool
    {
        return $this->values !== [];
    }
}
