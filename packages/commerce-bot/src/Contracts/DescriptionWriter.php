<?php

namespace Douxelia\CommerceBot\Contracts;

/**
 * Propose une description commerciale à partir de ce que l'admin a saisi.
 *
 * La proposition est toujours soumise à validation : elle n'est jamais écrite
 * telle quelle dans le catalogue.
 */
interface DescriptionWriter
{
    /**
     * @param  array<string, mixed>  $context  Valeurs déjà collectées (nom, catégorie…).
     * @return string|null  null si aucune suggestion n'a pu être produite.
     */
    public function suggest(array $context): ?string;
}
