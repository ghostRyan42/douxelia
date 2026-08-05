<?php

namespace App\CommerceBot;

use App\Models\Product;
use App\Models\Promotion;
use Douxelia\CommerceBot\Contracts\PromotionPort;
use Douxelia\CommerceBot\Data\PromotionDraft;
use Illuminate\Support\Facades\DB;

/**
 * Création de promotions dans le catalogue de Douxelia.
 */
class DouxeliaPromotionAdapter implements PromotionPort
{
    public function create(PromotionDraft $draft, string $idempotencyKey): int|string
    {
        $label = $draft->label.' — '.now()->translatedFormat('F Y');

        // Rejouer la même clé ne doit pas créer une seconde promotion.
        $existing = Promotion::where('libelle', $label)
            ->where('reduction_percent', $draft->discountPercent)
            ->whereDate('date_start', now()->toDateString())
            ->first();

        if ($existing !== null) {
            return $existing->id;
        }

        return DB::transaction(function () use ($draft, $label): int {
            $promotion = Promotion::create([
                'libelle' => $label,
                'reduction_percent' => $draft->discountPercent,
                'date_start' => now(),
                'date_end' => now()->addDays($draft->durationDays),
                'is_active' => true,
            ]);

            Product::whereIn('id', $draft->productIds)->update(['promo_id' => $promotion->id]);

            return $promotion->id;
        });
    }
}
