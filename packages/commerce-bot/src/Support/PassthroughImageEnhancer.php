<?php

namespace Douxelia\CommerceBot\Support;

use Douxelia\CommerceBot\Contracts\ImageEnhancer;
use Douxelia\CommerceBot\Data\IncomingImage;

/**
 * Ne retouche rien : l'image est rangée telle qu'elle a été envoyée.
 *
 * Implémentation par défaut, pour que le bot fonctionne sans dépendre d'un
 * service de détourage externe.
 */
final class PassthroughImageEnhancer implements ImageEnhancer
{
    public function enhance(IncomingImage $image): IncomingImage
    {
        return $image;
    }
}
