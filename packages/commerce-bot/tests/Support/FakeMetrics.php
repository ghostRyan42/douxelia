<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\MetricsPort;
use Douxelia\CommerceBot\Data\MetricsSnapshot;

final class FakeMetrics implements MetricsPort
{
    public ?int $requestedDays = null;

    public function __construct(private readonly ?MetricsSnapshot $snapshot = null)
    {
    }

    public function snapshot(int $days = 30): MetricsSnapshot
    {
        $this->requestedDays = $days;

        return $this->snapshot ?? new MetricsSnapshot(
            days: $days,
            revenue: 150000.0,
            revenueChange: 12.5,
            orders: 6,
            averageOrderValue: 25000.0,
            abandonedCarts: 2,
            topProducts: [['id' => 1, 'name' => 'Robe Émeraude', 'quantity' => 4, 'revenue' => 100000.0]],
            stagnantProducts: [['id' => 2, 'name' => 'Sac oublié', 'stock' => 7, 'days_since_sale' => null]],
            lowStock: [],
        );
    }
}
