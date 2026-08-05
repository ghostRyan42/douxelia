<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Data\CampaignRef;

/**
 * Les campagnes e-mail, telles que l'hôte les envoie.
 *
 * Le bot ne compose ni n'expédie aucun e-mail : il déclenche le flux existant
 * de la boutique. C'est ce qui préserve les gabarits, les jetons de
 * désinscription et la cadence d'envoi déjà en place.
 */
interface NewsletterPort
{
    /**
     * Nombre de destinataires, pour que l'admin sache ce qu'il déclenche.
     */
    public function audienceSize(): int;

    /**
     * @throws \RuntimeException  Si la campagne ne peut pas être constituée.
     */
    public function queueNewArrivals(string $requestedBy, string $idempotencyKey): CampaignRef;

    /**
     * @throws \RuntimeException
     */
    public function queuePromotion(int|string $promotionId, string $requestedBy, string $idempotencyKey): CampaignRef;
}
