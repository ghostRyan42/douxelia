<?php

namespace App\Services;

use App\Enums\Product_status;
use App\Models\CatalogFilter;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Construit la charge utile envoyée au catalogue : pour chaque filtre configuré
 * par l'admin, on calcule les valeurs réellement présentes dans les produits
 * (et le nombre de produits concernés) au lieu d'une liste figée.
 */
class CatalogFilterService
{
    /**
     * @param  Collection  $products  Produits (modèles Eloquent) du catalogue.
     * @return array<int, array>
     */
    public function build(Collection $products): array
    {
        return CatalogFilter::configured()
            ->map(fn (array $filter) => $this->resolve($filter, $products))
            ->filter()
            ->values()
            ->all();
    }

    private function resolve(array $filter, Collection $products): ?array
    {
        $base = [
            'key' => $filter['key'],
            'label' => $filter['label'],
            'source' => $filter['source'],
            'type' => $filter['type'],
            'multiple' => (bool) ($filter['is_multiple'] ?? true),
        ];

        return match ($filter['source']) {
            CatalogFilter::SOURCE_COLOR => $this->optionsFilter($base, $this->countByDetail($products, 'colors')),
            CatalogFilter::SOURCE_SIZE => $this->optionsFilter($base, $this->countByDetail($products, 'sizes')),
            CatalogFilter::SOURCE_PRICE => $this->priceFilter($base, $products),
            CatalogFilter::SOURCE_AVAILABILITY => $this->optionsFilter($base, $this->countByAvailability($products)),
            CatalogFilter::SOURCE_PROMOTION => $this->toggleFilter($base, $products),
            CatalogFilter::SOURCE_RATING => $this->ratingFilter($base, $products),
            CatalogFilter::SOURCE_PRODUCT_STATUS => $this->optionsFilter($base, $this->countByStatus($products)),
            CatalogFilter::SOURCE_CUSTOM => $this->optionsFilter($base, $this->customOptions($filter)),
            default => null,
        };
    }

    /**
     * Un filtre à options n'est affiché que s'il a au moins deux valeurs :
     * proposer « Couleur : noir » quand tout le catalogue est noir n'aide personne.
     */
    private function optionsFilter(array $base, array $options): ?array
    {
        if (count($options) < 2) {
            return null;
        }

        return $base + ['options' => $options];
    }

    private function priceFilter(array $base, Collection $products): ?array
    {
        $prices = $products
            ->map(fn ($product) => (float) ($product->reduce_price ?? $product->price))
            ->filter(fn ($price) => $price > 0);

        if ($prices->count() < 2) {
            return null;
        }

        $min = (int) floor($prices->min());
        $max = (int) ceil($prices->max());

        if ($min === $max) {
            return null;
        }

        return $base + [
            'min' => $min,
            'max' => $max,
            'step' => max(1, (int) round(($max - $min) / 100)),
        ];
    }

    private function toggleFilter(array $base, Collection $products): ?array
    {
        $count = $products->filter(fn ($product) => $this->isPromoted($product))->count();

        if ($count === 0 || $count === $products->count()) {
            return null;
        }

        return $base + ['count' => $count];
    }

    private function ratingFilter(array $base, Collection $products): ?array
    {
        $rated = $products->filter(fn ($product) => (float) ($product->rating ?? 0) > 0);

        if ($rated->isEmpty()) {
            return null;
        }

        $options = collect(range(4, 1))
            ->map(fn (int $stars) => [
                'value' => $stars,
                'label' => "{$stars} étoile" . ($stars > 1 ? 's' : '') . ' et plus',
                'count' => $products->filter(fn ($product) => (float) ($product->rating ?? 0) >= $stars)->count(),
            ])
            ->filter(fn (array $option) => $option['count'] > 0)
            ->values()
            ->all();

        return count($options) < 2 ? null : $base + ['options' => $options];
    }

    /**
     * Valeurs issues de product_details.sizes / product_details.colors.
     */
    private function countByDetail(Collection $products, string $attribute): array
    {
        $counts = [];
        $labels = [];

        foreach ($products as $product) {
            $values = $this->toList($product->details?->{$attribute});

            foreach ($values as $value) {
                $label = is_array($value) ? ($value['name'] ?? $value['label'] ?? reset($value)) : $value;
                $label = trim((string) $label);

                if ($label === '') {
                    continue;
                }

                $slug = Str::slug($label) ?: Str::lower($label);
                $counts[$slug] = ($counts[$slug] ?? 0) + 1;
                $labels[$slug] ??= $label;
            }
        }

        return $this->toOptions($counts, $labels);
    }

    /**
     * `sizes` / `colors` sont castés en tableau, mais l'admin les enregistre
     * via `json_encode()` : la valeur relue est alors une chaîne JSON. On
     * accepte les deux formes pour ne perdre aucune valeur de filtre.
     */
    private function toList(mixed $value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (! is_string($value) || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function countByAvailability(Collection $products): array
    {
        $inStock = $products->filter(fn ($product) => (int) ($product->stock ?? 0) > 0)->count();
        $outOfStock = $products->count() - $inStock;

        return array_values(array_filter([
            $inStock > 0 ? ['value' => 'in-stock', 'label' => 'En stock', 'count' => $inStock] : null,
            $outOfStock > 0 ? ['value' => 'out-of-stock', 'label' => 'Épuisé', 'count' => $outOfStock] : null,
        ]));
    }

    private function countByStatus(Collection $products): array
    {
        $counts = [];
        $labels = [];

        foreach (Product_status::cases() as $status) {
            $count = $products
                ->filter(fn ($product) => $this->statusValue($product) === $status->value)
                ->count();

            if ($count > 0) {
                $counts[$status->value] = $count;
                $labels[$status->value] = $status->label();
            }
        }

        return $this->toOptions($counts, $labels);
    }

    private function customOptions(array $filter): array
    {
        return collect($filter['options'] ?? [])
            ->map(function ($option) {
                $label = is_array($option) ? ($option['label'] ?? null) : $option;
                $label = trim((string) $label);

                if ($label === '') {
                    return null;
                }

                return [
                    'value' => is_array($option) && ! empty($option['value']) ? $option['value'] : Str::slug($label),
                    'label' => $label,
                    'count' => null,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function toOptions(array $counts, array $labels): array
    {
        arsort($counts);

        return collect($counts)
            ->map(fn (int $count, string $value) => [
                'value' => $value,
                'label' => $labels[$value] ?? $value,
                'count' => $count,
            ])
            ->values()
            ->all();
    }

    private function isPromoted($product): bool
    {
        return (float) ($product->reduce_price ?? $product->price) < (float) $product->price;
    }

    private function statusValue($product): ?string
    {
        $status = $product->product_status ?? null;

        return $status instanceof Product_status ? $status->value : $status;
    }
}
