<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Data\IncomingImage;

/**
 * Retouche une photo produit avant rangement : détourage, fond uni,
 * normalisation des dimensions.
 *
 * L'implémentation par défaut ne fait rien (voir PassthroughImageEnhancer) :
 * brancher un service de détourage est un choix de configuration, pas une
 * dépendance du bot.
 */
interface ImageEnhancer
{
    public function enhance(IncomingImage $image): IncomingImage;
}
