<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Ce qui empêche d'honorer une commande, et pourquoi.
 *
 * Le message est destiné à l'écran : il nomme les articles et dit ce qui
 * manque, plutôt que d'annoncer un échec sans recours.
 */
class InsufficientStock extends RuntimeException
{
    /**
     * @param  list<array{name: string, requested: int, available: int, reason: string}>  $shortages
     */
    public function __construct(public readonly array $shortages)
    {
        parent::__construct(self::describe($shortages));
    }

    /**
     * @param  list<array{name: string, requested: int, available: int, reason: string}>  $shortages
     */
    public static function describe(array $shortages): string
    {
        $lines = array_map(static function (array $shortage): string {
            if ($shortage['reason'] === 'offline') {
                return $shortage['name'].' : retiré de la vente';
            }

            return $shortage['name'].' : '.$shortage['requested'].' demandé(s), '
                .$shortage['available'].' en stock';
        }, $shortages);

        return 'Stock insuffisant — '.implode(' ; ', $lines).'.';
    }
}
