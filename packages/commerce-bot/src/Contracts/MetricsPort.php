<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Data\MetricsSnapshot;

/**
 * Ce que l'hôte rapporte de son activité.
 *
 * Alimente le récapitulatif demandé depuis Telegram, et servira de base aux
 * suggestions commerciales : un article qui stagne avec du stock est un
 * candidat naturel à la promotion.
 */
interface MetricsPort
{
    public function snapshot(int $days = 30): MetricsSnapshot;
}
