<?php

namespace Douxelia\CommerceBot\Data;

/**
 * Photographie de l'activité sur une période, telle que l'hôte la rapporte.
 *
 * Volontairement plate et sans logique : c'est un constat, pas un calcul. Les
 * suggestions commerciales se construisent par-dessus.
 */
final class MetricsSnapshot
{
    /**
     * @param  list<array{id: int|string, name: string, quantity: int, revenue: float}>  $topProducts
     * @param  list<array{id: int|string, name: string, stock: int, days_since_sale: int|null}>  $stagnantProducts
     * @param  list<array{id: int|string, name: string, stock: int}>  $lowStock
     */
    public function __construct(
        public readonly int $days,
        public readonly float $revenue,
        public readonly ?float $revenueChange,
        public readonly int $orders,
        public readonly float $averageOrderValue,
        public readonly int $abandonedCarts,
        public readonly array $topProducts = [],
        public readonly array $stagnantProducts = [],
        public readonly array $lowStock = [],
    ) {
    }

    /**
     * Résumé lisible, destiné à être envoyé tel quel dans Telegram.
     */
    public function toTelegramSummary(): string
    {
        $lines = [
            "Activité sur {$this->days} jours",
            '',
            'Chiffre d\'affaires : '.$this->formatMoney($this->revenue).$this->formatChange(),
            "Commandes : {$this->orders}",
            'Panier moyen : '.$this->formatMoney($this->averageOrderValue),
        ];

        if ($this->abandonedCarts > 0) {
            $lines[] = "Paniers abandonnés : {$this->abandonedCarts}";
        }

        if ($this->topProducts !== []) {
            $lines[] = '';
            $lines[] = 'Meilleures ventes :';

            foreach (array_slice($this->topProducts, 0, 3) as $product) {
                $lines[] = "• {$product['name']} — {$product['quantity']} vendu(s)";
            }
        }

        if ($this->stagnantProducts !== []) {
            $lines[] = '';
            $lines[] = 'Articles qui ne partent pas :';

            foreach (array_slice($this->stagnantProducts, 0, 3) as $product) {
                $depuis = $product['days_since_sale'] === null
                    ? 'jamais vendu'
                    : "dernière vente il y a {$product['days_since_sale']} j";

                $lines[] = "• {$product['name']} ({$depuis}, {$product['stock']} en stock)";
            }
        }

        return implode("\n", $lines);
    }

    private function formatMoney(float $value): string
    {
        return number_format($value, 0, ',', ' ').' F';
    }

    private function formatChange(): string
    {
        if ($this->revenueChange === null) {
            return '';
        }

        $sign = $this->revenueChange > 0 ? '+' : '';

        return ' ('.$sign.number_format($this->revenueChange, 1, ',', ' ').' % vs période précédente)';
    }
}
