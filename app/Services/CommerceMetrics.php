<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Newsletter;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Les chiffres de la boutique.
 *
 * Une seule implémentation pour deux usages : le tableau de bord du
 * back-office, et les suggestions commerciales du module Telegram.
 *
 * Toutes les agrégations par jour se font en PHP : MONTH(), DAY() et
 * DATE_FORMAT() n'existent pas sur SQLite, et les tests tournent dessus.
 */
class CommerceMetrics
{
    /**
     * Statuts qui représentent une vente réelle. Une commande annulée ne
     * compte ni dans le chiffre d'affaires ni dans le panier moyen.
     */
    private const HONOURED = [
        OrderStatus::PENDING,
        OrderStatus::PROCESSING,
        OrderStatus::PAID,
        OrderStatus::SHIPPED,
        OrderStatus::DELIVERED,
    ];

    public function __construct(
        private readonly CarbonImmutable $from,
        private readonly CarbonImmutable $to,
    ) {
    }

    /**
     * @param  int  $days  Longueur de la fenêtre observée.
     */
    public static function lastDays(int $days = 30): self
    {
        $to = CarbonImmutable::now()->endOfDay();

        return new self($to->subDays(max(1, $days) - 1)->startOfDay(), $to);
    }

    public function from(): CarbonImmutable
    {
        return $this->from;
    }

    public function to(): CarbonImmutable
    {
        return $this->to;
    }

    public function lengthInDays(): int
    {
        return $this->from->diffInDays($this->to) + 1;
    }

    /**
     * La même durée, juste avant : c'est ce qui donne du sens à un chiffre.
     */
    public function previousPeriod(): self
    {
        $length = $this->lengthInDays();

        return new self(
            $this->from->subDays($length)->startOfDay(),
            $this->from->subDay()->endOfDay(),
        );
    }

    // -----------------------------------------------------------------------
    // Indicateurs clés
    // -----------------------------------------------------------------------

    /**
     * Chiffre d'affaires, commandes annulées exclues.
     */
    public function revenue(): float
    {
        return (float) $this->honouredOrders()->sum('total_price');
    }

    public function orderCount(): int
    {
        return $this->honouredOrders()->count();
    }

    /**
     * Panier moyen : l'indicateur qui dit si on vend plus ou mieux.
     */
    public function averageOrderValue(): float
    {
        $count = $this->orderCount();

        return $count === 0 ? 0.0 : round($this->revenue() / $count, 2);
    }

    public function cancellationRate(): float
    {
        $total = Order::whereBetween('created_at', $this->window())->count();

        if ($total === 0) {
            return 0.0;
        }

        $cancelled = Order::whereBetween('created_at', $this->window())
            ->where('status', OrderStatus::CANCELED)
            ->count();

        return round($cancelled / $total * 100, 1);
    }

    public function newCustomers(): int
    {
        return User::where('is_admin', false)
            ->whereBetween('created_at', $this->window())
            ->count();
    }

    /**
     * Clients ayant commandé plus d'une fois : la fidélité, pas le volume.
     */
    public function repeatCustomerRate(): float
    {
        $buyers = $this->honouredOrders()
            ->select('user_id')
            ->get()
            ->groupBy('user_id');

        if ($buyers->isEmpty()) {
            return 0.0;
        }

        $repeat = $buyers->filter(static fn (Collection $orders): bool => $orders->count() > 1)->count();

        return round($repeat / $buyers->count() * 100, 1);
    }

    /**
     * Paniers contenant des articles alors que le client n'a pas commandé
     * depuis. Ce sont des ventes récupérables, pas une statistique.
     */
    public function abandonedCarts(): int
    {
        return Cart::query()
            ->whereBetween('updated_at', $this->window())
            ->whereNotNull('user_id')
            ->get()
            ->groupBy('user_id')
            ->filter(fn (Collection $lines, $userId): bool => ! Order::where('user_id', $userId)
                ->where('created_at', '>=', $lines->max('updated_at'))
                ->exists())
            ->count();
    }

    public function averageRating(): float
    {
        $ratings = Review::whereBetween('created_at', $this->window())->pluck('rating');

        return $ratings->isEmpty() ? 0.0 : round($ratings->avg(), 2);
    }

    public function newsletterSubscribers(): int
    {
        return Newsletter::where('isVerified', true)->count()
            + User::where('is_admin', false)->where('isNewsLetter', true)->count();
    }

    // -----------------------------------------------------------------------
    // Séries et classements
    // -----------------------------------------------------------------------

    /**
     * Chiffre d'affaires et nombre de commandes, jour par jour, y compris les
     * jours sans vente — un trou dans une courbe se lit mal.
     *
     * @return list<array{date: string, timestamp: int, revenue: float, orders: int}>
     */
    public function dailyRevenue(): array
    {
        $orders = $this->honouredOrders()
            ->get(['created_at', 'total_price'])
            ->groupBy(static fn (Order $order): string => $order->created_at->toDateString());

        $series = [];

        for ($day = $this->from; $day->lessThanOrEqualTo($this->to); $day = $day->addDay()) {
            $key = $day->toDateString();
            $ofDay = $orders->get($key, collect());

            $series[] = [
                'date' => $key,
                'timestamp' => $day->startOfDay()->getTimestampMs(),
                'revenue' => round((float) $ofDay->sum('total_price'), 2),
                'orders' => $ofDay->count(),
            ];
        }

        return $series;
    }

    /**
     * Produits les plus vendus sur la période, par chiffre d'affaires.
     *
     * @return list<array{id: int, name: string, quantity: int, revenue: float}>
     */
    public function topProducts(int $limit = 10): array
    {
        return $this->soldItems()
            ->groupBy('product_id')
            ->map(static function (Collection $items): array {
                $first = $items->first();

                return [
                    'id' => (int) $first->product_id,
                    'name' => $first->product?->name ?? 'Produit supprimé',
                    'quantity' => (int) $items->sum('quantity'),
                    'revenue' => round((float) $items->sum('price'), 2),
                ];
            })
            ->sortByDesc('revenue')
            ->take($limit)
            ->values()
            ->all();
    }

    /**
     * Répartition du chiffre d'affaires par catégorie.
     *
     * @return list<array{category: string, revenue: float, share: float}>
     */
    public function revenueByCategory(): array
    {
        $items = $this->soldItems();
        $total = (float) $items->sum('price');

        if ($total <= 0.0) {
            return [];
        }

        return $items
            ->groupBy(static fn (OrderItem $item): string => $item->product?->category?->name ?? 'Sans catégorie')
            ->map(static fn (Collection $group, string $category): array => [
                'category' => $category,
                'revenue' => round((float) $group->sum('price'), 2),
                'share' => 0.0,
            ])
            ->map(static function (array $row) use ($total): array {
                $row['share'] = round($row['revenue'] / $total * 100, 1);

                return $row;
            })
            ->sortByDesc('revenue')
            ->values()
            ->all();
    }

    /**
     * Répartition des commandes par statut : où se bloque le flux.
     *
     * @return list<array{status: string, label: string, count: int, color: string}>
     */
    public function orderFunnel(): array
    {
        $counts = Order::whereBetween('created_at', $this->window())
            ->get(['status'])
            ->countBy(static fn (Order $order): string => $order->status->value);

        return collect(OrderStatus::cases())
            ->map(static fn (OrderStatus $status): array => [
                'status' => $status->value,
                'label' => $status->label(),
                'count' => (int) ($counts[$status->value] ?? 0),
                'color' => $status->getColor(),
            ])
            ->values()
            ->all();
    }

    // -----------------------------------------------------------------------
    // Ce sur quoi l'admin peut agir
    // -----------------------------------------------------------------------

    /**
     * Articles actifs dont le stock est au plus bas.
     *
     * @return list<array{id: int, name: string, stock: int, slug: string}>
     */
    public function lowStock(int $threshold = 3, int $limit = 10): array
    {
        return Product::where('status', 'active')
            ->where('stock', '<=', $threshold)
            ->orderBy('stock')
            ->limit($limit)
            ->get()
            ->map(static fn (Product $p): array => [
                'id' => $p->id,
                'name' => $p->name,
                'stock' => (int) $p->stock,
                'slug' => $p->slug,
            ])
            ->all();
    }

    /**
     * Articles en ligne, en stock, mais qui ne se vendent pas.
     *
     * C'est la matière première des suggestions de promotion.
     *
     * @return list<array{id: int, name: string, stock: int, days_since_sale: int|null}>
     */
    public function stagnantProducts(int $sinceDays = 60, int $limit = 10): array
    {
        $threshold = CarbonImmutable::now()->subDays($sinceDays);

        $lastSaleByProduct = OrderItem::with('order')
            ->get(['product_id', 'order_id'])
            ->filter(static fn (OrderItem $item): bool => $item->order !== null)
            ->groupBy('product_id')
            ->map(static fn (Collection $items) => $items->max(static fn (OrderItem $i) => $i->order->created_at));

        return Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->get()
            ->map(static function (Product $product) use ($lastSaleByProduct): array {
                $last = $lastSaleByProduct->get($product->id);

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'stock' => (int) $product->stock,
                    'last_sale' => $last,
                    'days_since_sale' => $last !== null ? $last->diffInDays(now()) : null,
                ];
            })
            ->filter(static fn (array $row): bool => $row['last_sale'] === null || $row['last_sale']->lessThan($threshold))
            // Jamais vendu d'abord, puis du plus ancien au plus récent.
            ->sortByDesc(static fn (array $row): int => $row['days_since_sale'] ?? PHP_INT_MAX)
            ->take($limit)
            ->map(static fn (array $row): array => [
                'id' => $row['id'],
                'name' => $row['name'],
                'stock' => $row['stock'],
                'days_since_sale' => $row['days_since_sale'],
            ])
            ->values()
            ->all();
    }

    /**
     * Articles dont les clients se plaignent.
     *
     * @return list<array{id: int, name: string, rating: float, reviews: int}>
     */
    public function poorlyRatedProducts(float $below = 3.0, int $limit = 5): array
    {
        return Review::with('product')
            ->get()
            ->filter(static fn (Review $review): bool => $review->product !== null)
            ->groupBy('product_id')
            ->map(static function (Collection $reviews): array {
                $product = $reviews->first()->product;

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'rating' => round((float) $reviews->avg('rating'), 2),
                    'reviews' => $reviews->count(),
                ];
            })
            ->filter(static fn (array $row): bool => $row['rating'] < $below)
            ->sortBy('rating')
            ->take($limit)
            ->values()
            ->all();
    }

    // -----------------------------------------------------------------------
    // Comparaison
    // -----------------------------------------------------------------------

    /**
     * Évolution en pourcentage d'un indicateur par rapport à la période
     * précédente. `null` quand la comparaison n'a pas de sens (base nulle).
     */
    public function changeIn(string $metric): ?float
    {
        $previous = $this->previousPeriod();

        $before = (float) $previous->{$metric}();
        $now = (float) $this->{$metric}();

        if ($before <= 0.0) {
            return $now > 0.0 ? null : 0.0;
        }

        return round(($now - $before) / $before * 100, 1);
    }

    /**
     * L'essentiel, en une fois — ce que consomment le tableau de bord et le
     * module Telegram.
     */
    public function summary(): array
    {
        return [
            'period' => [
                'from' => $this->from->toDateString(),
                'to' => $this->to->toDateString(),
                'days' => $this->lengthInDays(),
            ],
            'revenue' => $this->revenue(),
            'revenue_change' => $this->changeIn('revenue'),
            'orders' => $this->orderCount(),
            'orders_change' => $this->changeIn('orderCount'),
            'average_order_value' => $this->averageOrderValue(),
            'average_order_value_change' => $this->changeIn('averageOrderValue'),
            'new_customers' => $this->newCustomers(),
            'new_customers_change' => $this->changeIn('newCustomers'),
            'repeat_customer_rate' => $this->repeatCustomerRate(),
            'cancellation_rate' => $this->cancellationRate(),
            'abandoned_carts' => $this->abandonedCarts(),
            'average_rating' => $this->averageRating(),
            'newsletter_subscribers' => $this->newsletterSubscribers(),
        ];
    }

    // -----------------------------------------------------------------------
    // Interne
    // -----------------------------------------------------------------------

    /**
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    private function window(): array
    {
        return [$this->from, $this->to];
    }

    private function honouredOrders()
    {
        return Order::whereBetween('created_at', $this->window())
            ->whereIn('status', array_map(static fn (OrderStatus $s): string => $s->value, self::HONOURED));
    }

    /**
     * Lignes de commande honorées sur la période.
     *
     * @return Collection<int, OrderItem>
     */
    private function soldItems(): Collection
    {
        $orderIds = $this->honouredOrders()->pluck('id');

        return OrderItem::with('product.category')
            ->whereIn('order_id', $orderIds)
            ->get();
    }
}
