<?php

namespace App\CommerceBot;

use App\Services\CommerceMetrics;
use Douxelia\CommerceBot\Contracts\MetricsPort;
use Douxelia\CommerceBot\Data\MetricsSnapshot;

/**
 * Expose au module Telegram les chiffres déjà calculés pour le tableau de bord.
 *
 * Une seule implémentation des métriques, deux consommateurs : le back-office
 * et le bot ne peuvent pas diverger.
 */
class DouxeliaMetricsAdapter implements MetricsPort
{
    public function snapshot(int $days = 30): MetricsSnapshot
    {
        $metrics = CommerceMetrics::lastDays($days);
        $summary = $metrics->summary();

        return new MetricsSnapshot(
            days: $summary['period']['days'],
            revenue: $summary['revenue'],
            revenueChange: $summary['revenue_change'],
            orders: $summary['orders'],
            averageOrderValue: $summary['average_order_value'],
            abandonedCarts: $summary['abandoned_carts'],
            topProducts: $metrics->topProducts(5),
            stagnantProducts: $metrics->stagnantProducts(limit: 5),
            lowStock: $metrics->lowStock(limit: 5),
        );
    }
}
