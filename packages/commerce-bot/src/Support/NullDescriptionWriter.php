<?php

namespace Douxelia\CommerceBot\Support;

use Douxelia\CommerceBot\Contracts\DescriptionWriter;

/**
 * Ne propose aucune description : l'admin saisit la sienne.
 *
 * Utilisée quand aucun fournisseur n'est configuré, et en test.
 */
final class NullDescriptionWriter implements DescriptionWriter
{
    public function suggest(array $context): ?string
    {
        return null;
    }
}
