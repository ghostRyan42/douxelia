<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Data\PromotionDraft;

/**
 * Création de promotions chez l'hôte.
 */
interface PromotionPort
{
    /**
     * Crée la promotion et l'applique aux articles indiqués.
     *
     * @return int|string  Identifiant de la promotion créée.
     */
    public function create(PromotionDraft $draft, string $idempotencyKey): int|string;
}
