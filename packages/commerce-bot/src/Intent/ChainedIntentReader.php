<?php

namespace Douxelia\CommerceBot\Intent;

use Douxelia\CommerceBot\Contracts\IntentReader;
use Douxelia\CommerceBot\Schema\CatalogSchema;

/**
 * Essaie plusieurs lecteurs dans l'ordre, et retient le premier qui comprend.
 *
 * L'ordre est une décision de coût autant que de fiabilité : les règles
 * passent d'abord, gratuitement et sans appel réseau. Un lecteur qui échoue —
 * fournisseur injoignable, quota épuisé — ne fait pas tomber le bot : la
 * chaîne continue, et si personne ne comprend, l'admin est renvoyé vers les
 * commandes explicites.
 */
final class ChainedIntentReader implements IntentReader
{
    /** @var list<IntentReader> */
    private readonly array $readers;

    public function __construct(IntentReader ...$readers)
    {
        $this->readers = array_values($readers);
    }

    public function read(string $message, CatalogSchema $schema): ?Intent
    {
        foreach ($this->readers as $reader) {
            $intent = $reader->read($message, $schema);

            if ($intent !== null) {
                return $intent;
            }
        }

        return null;
    }
}
