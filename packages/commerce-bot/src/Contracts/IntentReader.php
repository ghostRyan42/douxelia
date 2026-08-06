<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Intent\Intent;
use Douxelia\CommerceBot\Schema\CatalogSchema;

/**
 * Interprète une phrase libre.
 *
 * Le module ne sait pas *qui* interprète : des règles, un modèle de langage,
 * ou les deux en cascade. C'est l'application qui en décide.
 */
interface IntentReader
{
    /**
     * @return Intent|null  null quand la phrase n'est pas comprise — auquel cas
     *                      le bot renvoie vers les commandes explicites.
     */
    public function read(string $message, CatalogSchema $schema): ?Intent;
}
