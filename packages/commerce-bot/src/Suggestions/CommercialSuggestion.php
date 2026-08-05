<?php

namespace Douxelia\CommerceBot\Suggestions;

use Douxelia\CommerceBot\Data\PromotionDraft;

/**
 * Une proposition faite à l'admin, avec la raison qui la motive.
 *
 * La raison compte autant que la proposition : un admin n'applique pas une
 * remise parce qu'un bot l'a dit, mais parce qu'il comprend pourquoi.
 */
final class CommercialSuggestion
{
    public function __construct(
        public readonly string $title,
        public readonly string $rationale,
        public readonly ?PromotionDraft $promotion = null,
        public readonly bool $suggestsCampaign = false,
    ) {
    }

    public function isActionable(): bool
    {
        return $this->promotion !== null || $this->suggestsCampaign;
    }
}
