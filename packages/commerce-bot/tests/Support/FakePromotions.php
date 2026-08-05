<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\PromotionPort;
use Douxelia\CommerceBot\Data\PromotionDraft;

final class FakePromotions implements PromotionPort
{
    /** @var list<PromotionDraft> */
    public array $created = [];

    public function create(PromotionDraft $draft, string $idempotencyKey): int|string
    {
        $this->created[] = $draft;

        return count($this->created);
    }
}
