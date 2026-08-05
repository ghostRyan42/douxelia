<?php

namespace Douxelia\CommerceBot\Data;

/**
 * Une promotion proposée à l'admin, avant qu'il ne l'accepte.
 */
final class PromotionDraft
{
    /**
     * @param  list<int|string>  $productIds
     */
    public function __construct(
        public readonly string $label,
        public readonly int $discountPercent,
        public readonly array $productIds,
        public readonly int $durationDays = 14,
    ) {
    }

    public function toArray(): array
    {
        return [
            'label' => $this->label,
            'discount' => $this->discountPercent,
            'products' => $this->productIds,
            'days' => $this->durationDays,
        ];
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            $payload['label'],
            (int) $payload['discount'],
            $payload['products'] ?? [],
            (int) ($payload['days'] ?? 14),
        );
    }
}
