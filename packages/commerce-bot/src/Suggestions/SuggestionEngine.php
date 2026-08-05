<?php

namespace Douxelia\CommerceBot\Suggestions;

use Douxelia\CommerceBot\Data\MetricsSnapshot;
use Douxelia\CommerceBot\Data\PromotionDraft;

/**
 * Déduit des propositions commerciales des chiffres rapportés par l'hôte.
 *
 * Règles explicites plutôt que modèle de langage : l'admin doit pouvoir
 * contester une proposition, ce qui suppose de savoir d'où elle sort. Un
 * modèle viendra plus tard pour *rédiger* le message, pas pour décider.
 */
final class SuggestionEngine
{
    public function __construct(
        /** En dessous, une remise n'incite personne. */
        private readonly int $minimumDiscount = 10,
        private readonly int $maximumDiscount = 30,
    ) {
    }

    /**
     * @return list<CommercialSuggestion>
     */
    public function from(MetricsSnapshot $metrics): array
    {
        return array_values(array_filter([
            $this->destockStagnant($metrics),
            $this->announceNewArrivals($metrics),
            $this->recoverAbandonedCarts($metrics),
            $this->watchRevenueDrop($metrics),
            $this->restock($metrics),
        ]));
    }

    /**
     * Des articles en stock qui ne partent pas : le cas d'école de la remise.
     * Plus l'article dort, plus la remise proposée est forte.
     */
    private function destockStagnant(MetricsSnapshot $metrics): ?CommercialSuggestion
    {
        if ($metrics->stagnantProducts === []) {
            return null;
        }

        $candidates = array_slice($metrics->stagnantProducts, 0, 5);
        $names = array_map(static fn (array $p): string => $p['name'], $candidates);

        $oldest = max(array_map(
            // Jamais vendu : on le traite comme un an de sommeil.
            static fn (array $p): int => $p['days_since_sale'] ?? 365,
            $candidates,
        ));

        $discount = min($this->maximumDiscount, max($this->minimumDiscount, intdiv($oldest, 30) * 10));
        $stock = array_sum(array_map(static fn (array $p): int => $p['stock'], $candidates));

        return new CommercialSuggestion(
            title: 'Déstocker les articles qui dorment',
            rationale: count($candidates).' article(s) en ligne totalisant '.$stock
                ." unités n'ont rien vendu depuis longtemps : ".implode(', ', $names).'.',
            promotion: new PromotionDraft(
                label: 'Déstockage',
                discountPercent: $discount,
                productIds: array_map(static fn (array $p) => $p['id'], $candidates),
            ),
        );
    }

    /**
     * Quand l'activité ne progresse pas, une relance auprès des abonnés est le
     * levier le moins coûteux.
     */
    private function announceNewArrivals(MetricsSnapshot $metrics): ?CommercialSuggestion
    {
        if ($metrics->orders > 0 && $metrics->revenueChange !== null && $metrics->revenueChange > 0) {
            // L'activité progresse déjà : rien à forcer.
            return null;
        }

        return new CommercialSuggestion(
            title: 'Annoncer les nouveautés',
            rationale: $metrics->orders === 0
                ? "Aucune commande sur la période : une relance auprès des abonnés peut réamorcer l'activité."
                : "Le chiffre d'affaires ne progresse pas : annoncer les nouveautés relance l'attention.",
            suggestsCampaign: true,
        );
    }

    private function recoverAbandonedCarts(MetricsSnapshot $metrics): ?CommercialSuggestion
    {
        if ($metrics->abandonedCarts < 3) {
            return null;
        }

        return new CommercialSuggestion(
            title: 'Récupérer les paniers abandonnés',
            rationale: $metrics->abandonedCarts.' panier(s) rempli(s) sans commande. '
                .'Ce sont des clients déjà décidés, à un obstacle près.',
        );
    }

    private function watchRevenueDrop(MetricsSnapshot $metrics): ?CommercialSuggestion
    {
        if ($metrics->revenueChange === null || $metrics->revenueChange > -15) {
            return null;
        }

        return new CommercialSuggestion(
            title: "Chiffre d'affaires en recul",
            rationale: 'Recul de '.abs(round($metrics->revenueChange, 1)).' % par rapport à la période précédente. '
                .'À rapprocher du stock disponible et des articles mis en avant.',
        );
    }

    private function restock(MetricsSnapshot $metrics): ?CommercialSuggestion
    {
        $empty = array_filter($metrics->lowStock, static fn (array $p): bool => ($p['stock'] ?? 0) === 0);

        if ($empty === []) {
            return null;
        }

        return new CommercialSuggestion(
            title: 'Réapprovisionner',
            rationale: count($empty).' article(s) en ligne sont épuisés : '
                .implode(', ', array_map(static fn (array $p): string => $p['name'], $empty)).'.',
        );
    }
}
