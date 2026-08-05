<?php

namespace App\CommerceBot;

use App\Services\NewsletterAudience;
use App\Services\NewsletterCampaignService;
use Douxelia\CommerceBot\Contracts\NewsletterPort;
use Douxelia\CommerceBot\Data\CampaignRef;

/**
 * Le bot ne compose ni n'expédie aucun e-mail : il déclenche le flux de
 * campagne existant, qui conserve les gabarits, les jetons de désinscription
 * et la cadence d'envoi.
 */
class DouxeliaNewsletterAdapter implements NewsletterPort
{
    public function __construct(
        private readonly NewsletterAudience $audience,
        private readonly NewsletterCampaignService $campaigns,
    ) {
    }

    public function audienceSize(): int
    {
        return $this->audience->count();
    }

    public function queueNewArrivals(string $requestedBy, string $idempotencyKey): CampaignRef
    {
        return $this->toRef($this->campaigns->queueNewArrivals($requestedBy, $idempotencyKey));
    }

    public function queuePromotion(int|string $promotionId, string $requestedBy, string $idempotencyKey): CampaignRef
    {
        return $this->toRef($this->campaigns->queuePromotion((int) $promotionId, $requestedBy, $idempotencyKey));
    }

    private function toRef(\App\Models\NewsletterCampaign $campaign): CampaignRef
    {
        return new CampaignRef(
            id: $campaign->id,
            subject: $campaign->subject,
            recipients: $campaign->recipients_total,
        );
    }
}
