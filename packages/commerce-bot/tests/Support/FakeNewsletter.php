<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\NewsletterPort;
use Douxelia\CommerceBot\Data\CampaignRef;
use RuntimeException;

final class FakeNewsletter implements NewsletterPort
{
    /** @var list<array{key: string, by: string}> */
    public array $queued = [];

    public int $audience = 12;

    public ?string $failWith = null;

    public function audienceSize(): int
    {
        return $this->audience;
    }

    public function queueNewArrivals(string $requestedBy, string $idempotencyKey): CampaignRef
    {
        if ($this->failWith !== null) {
            throw new RuntimeException($this->failWith);
        }

        $this->queued[] = ['key' => $idempotencyKey, 'by' => $requestedBy];

        return new CampaignRef(count($this->queued), 'Nos nouveautés', $this->audience);
    }

    public function queuePromotion(int|string $promotionId, string $requestedBy, string $idempotencyKey): CampaignRef
    {
        $this->queued[] = ['key' => $idempotencyKey, 'by' => $requestedBy];

        return new CampaignRef(count($this->queued), 'Ventes flash', $this->audience);
    }
}
