<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Data\IncomingImage;
use Douxelia\CommerceBot\Data\MediaRef;

/**
 * Range une image là où l'hôte range ses fichiers.
 *
 * Le bot ne connaît ni le disque, ni l'arborescence, ni l'URL publique.
 */
interface MediaStorePort
{
    public function store(IncomingImage $image): MediaRef;
}
