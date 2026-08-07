<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\InsufficientStock;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Le lien entre une commande et le stock.
 *
 * Le stock n'est pas retiré au moment où le client commande : une commande en
 * attente n'engage rien. Il l'est quand l'administration valide, et il revient
 * si la commande est annulée ou remise en attente. Une commande porte la date
 * à laquelle son stock a été retiré : c'est ce qui rend l'opération rejouable
 * sans double décompte.
 */
class OrderStock
{
    /**
     * Statuts pour lesquels la marchandise est engagée.
     *
     * @var list<OrderStatus>
     */
    private const HONOURED = [
        OrderStatus::PROCESSING,
        OrderStatus::PAID,
        OrderStatus::SHIPPED,
        OrderStatus::DELIVERED,
    ];

    public static function honours(OrderStatus $status): bool
    {
        return in_array($status, self::HONOURED, true);
    }

    /**
     * Aligne le stock sur le statut visé, dans un sens ou dans l'autre.
     *
     * @throws InsufficientStock
     */
    public function syncWith(Order $order, OrderStatus $status): void
    {
        self::honours($status) ? $this->apply($order) : $this->release($order);
    }

    /**
     * Retire du stock ce que la commande emporte. Sans effet si c'est déjà fait.
     *
     * @throws InsufficientStock
     */
    public function apply(Order $order): void
    {
        if ($order->stock_applied_at !== null) {
            return;
        }

        DB::transaction(function () use ($order): void {
            $shortages = $this->shortages($order, locking: true);

            if ($shortages !== []) {
                throw new InsufficientStock($shortages);
            }

            foreach ($this->quantities($order) as $productId => $quantity) {
                Product::whereKey($productId)->decrement('stock', $quantity);
            }

            $order->forceFill(['stock_applied_at' => now()])->save();
        });
    }

    /**
     * Remet en stock ce qui avait été retiré. Sans effet si rien ne l'avait été.
     */
    public function release(Order $order): void
    {
        if ($order->stock_applied_at === null) {
            return;
        }

        DB::transaction(function () use ($order): void {
            foreach ($this->quantities($order) as $productId => $quantity) {
                Product::whereKey($productId)->increment('stock', $quantity);
            }

            $order->forceFill(['stock_applied_at' => null])->save();
        });
    }

    /**
     * Ce qui manque pour honorer la commande.
     *
     * @return list<array{name: string, requested: int, available: int, reason: string}>
     */
    public function shortages(Order $order, bool $locking = false): array
    {
        $wanted = $this->quantities($order);

        if ($wanted === []) {
            return [];
        }

        $products = Product::whereIn('id', array_keys($wanted))
            ->when($locking, fn ($query) => $query->lockForUpdate())
            ->get()
            ->keyBy('id');

        $shortages = [];

        foreach ($wanted as $productId => $quantity) {
            $product = $products->get($productId);

            if ($product === null) {
                // L'article a été supprimé du catalogue depuis la commande.
                $shortages[] = [
                    'name' => 'Article #'.$productId,
                    'requested' => $quantity,
                    'available' => 0,
                    'reason' => 'offline',
                ];

                continue;
            }

            if ((int) $product->stock < $quantity) {
                $shortages[] = [
                    'name' => $product->name,
                    'requested' => $quantity,
                    'available' => max(0, (int) $product->stock),
                    'reason' => 'stock',
                ];
            }
        }

        return $shortages;
    }

    /**
     * Ce qui empêcherait de commander le panier tel quel : stock épuisé depuis
     * l'ajout, ou article retiré de la vente entre-temps.
     *
     * @param  Collection<int, \App\Models\Cart>  $items
     * @return list<array{name: string, requested: int, available: int, reason: string}>
     */
    public function cartShortages(Collection $items): array
    {
        $wanted = [];

        foreach ($items as $item) {
            // Le même article peut figurer plusieurs fois — une taille par ligne.
            $wanted[$item->product_id] = ($wanted[$item->product_id] ?? 0) + (int) $item->quantity;
        }

        if ($wanted === []) {
            return [];
        }

        $products = Product::whereIn('id', array_keys($wanted))->get()->keyBy('id');
        $shortages = [];

        foreach ($wanted as $productId => $quantity) {
            $product = $products->get($productId);

            if ($product === null || $product->status !== 'active') {
                $shortages[] = [
                    'name' => $product->name ?? 'Article #'.$productId,
                    'requested' => $quantity,
                    'available' => 0,
                    'reason' => 'offline',
                ];

                continue;
            }

            if ((int) $product->stock < $quantity) {
                $shortages[] = [
                    'name' => $product->name,
                    'requested' => $quantity,
                    'available' => max(0, (int) $product->stock),
                    'reason' => 'stock',
                ];
            }
        }

        return $shortages;
    }

    /**
     * Quantité commandée par article, lignes cumulées.
     *
     * @return array<int, int>
     */
    private function quantities(Order $order): array
    {
        $order->loadMissing('orderItems');

        $quantities = [];

        foreach ($order->orderItems as $item) {
            if ($item->product_id === null) {
                continue;
            }

            $quantities[$item->product_id] = ($quantities[$item->product_id] ?? 0) + (int) $item->quantity;
        }

        return $quantities;
    }
}
