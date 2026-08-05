<?php

namespace App\Services;

use App\Jobs\SendCampaignEmail;
use App\Mail\NewArrivalsMail;
use App\Mail\PromotionsEmail;
use App\Models\NewsletterCampaign;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Met une campagne en file d'attente, étalée dans le temps.
 *
 * Un envoi en rafale depuis une requête HTTP dépasse le délai d'exécution dès
 * quelques centaines d'abonnés, et un pic d'envoi abîme la réputation
 * d'expédition du domaine. Chaque destinataire reçoit donc son propre job,
 * décalé pour tenir une cadence configurable.
 */
class NewsletterCampaignService
{
    public function __construct(private readonly NewsletterAudience $audience)
    {
    }

    /**
     * Prépare une campagne « nouveautés ».
     */
    public function queueNewArrivals(?string $requestedBy = null, ?string $idempotencyKey = null): NewsletterCampaign
    {
        $products = Product::where('status', 'active')
            ->where('product_status', 'new_arrival')
            ->latest()
            ->limit(6)
            ->get();

        if ($products->isEmpty()) {
            throw new RuntimeException("Aucune nouveauté à annoncer : la campagne n'a pas été créée.");
        }

        return $this->queue(
            type: NewsletterCampaign::TYPE_NEW_ARRIVALS,
            subject: '🌟 Découvrez nos Nouveautés - Douxelia',
            payload: ['product_ids' => $products->pluck('id')->all()],
            requestedBy: $requestedBy,
            idempotencyKey: $idempotencyKey,
            mailableFor: fn (array $recipient): Mailable => new NewArrivalsMail(
                $this->newArrivalsData($recipient, $products),
            ),
        );
    }

    /**
     * Prépare une campagne « promotion ».
     */
    public function queuePromotion(int $promotionId, ?string $requestedBy = null, ?string $idempotencyKey = null): NewsletterCampaign
    {
        $promotion = Promotion::with('products')->find($promotionId);

        if ($promotion === null) {
            throw new RuntimeException("Promotion #{$promotionId} introuvable.");
        }

        if ($promotion->products->isEmpty()) {
            throw new RuntimeException("La promotion « {$promotion->libelle} » ne concerne aucun article.");
        }

        return $this->queue(
            type: NewsletterCampaign::TYPE_PROMOTION,
            subject: "🔥 Ventes Flash - Jusqu'à -{$promotion->reduction_percent}% - Douxelia",
            payload: ['promotion_id' => $promotion->id],
            requestedBy: $requestedBy,
            idempotencyKey: $idempotencyKey,
            mailableFor: fn (array $recipient): Mailable => new PromotionsEmail(
                $this->promotionData($recipient, $promotion),
            ),
        );
    }

    /**
     * @param  \Closure(array): Mailable  $mailableFor
     */
    private function queue(
        string $type,
        string $subject,
        array $payload,
        ?string $requestedBy,
        ?string $idempotencyKey,
        \Closure $mailableFor,
    ): NewsletterCampaign {
        $key = $idempotencyKey ?? $type.'-'.now()->format('YmdHis');

        // Une même demande ne doit pas partir deux fois : Telegram redélivre,
        // et l'admin peut appuyer deux fois sur « envoyer ».
        $existing = NewsletterCampaign::where('idempotency_key', $key)->first();

        if ($existing !== null) {
            return $existing;
        }

        $recipients = $this->audience->recipients();

        if ($recipients->isEmpty()) {
            throw new RuntimeException("Aucun destinataire : la campagne n'a pas été créée.");
        }

        $campaign = NewsletterCampaign::create([
            'type' => $type,
            'subject' => $subject,
            'payload' => $payload,
            'status' => NewsletterCampaign::STATUS_QUEUED,
            'recipients_total' => $recipients->count(),
            'idempotency_key' => $key,
            'requested_by' => $requestedBy,
        ]);

        $this->dispatchProgressively($campaign, $recipients, $mailableFor);

        return $campaign;
    }

    /**
     * Répartit les envois dans le temps selon la cadence configurée.
     *
     * @param  Collection<int, array{email: string, name: string, token: string}>  $recipients
     */
    private function dispatchProgressively(NewsletterCampaign $campaign, Collection $recipients, \Closure $mailableFor): void
    {
        $perMinute = max(1, (int) config('newsletter.rate_per_minute', 20));
        $interval = 60 / $perMinute;

        foreach ($recipients->values() as $index => $recipient) {
            SendCampaignEmail::dispatch($campaign, $recipient['email'], $mailableFor($recipient))
                ->delay(now()->addSeconds((int) round($index * $interval)));
        }
    }

    private function newArrivalsData(array $recipient, Collection $products): array
    {
        return [
            'customer_name' => $recipient['name'],
            'shop_url' => route('product.byCategory'),
            'unsubscribe_url' => $this->audience->unsubscribeUrl($recipient['token']),
            'products' => $products->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->reduce_price,
                'image_url' => $product->image_url,
                'url' => route('product.detail', $product->slug),
                'badge' => 'Nouveau',
            ])->all(),
        ];
    }

    private function promotionData(array $recipient, Promotion $promotion): array
    {
        return [
            'customer_name' => $recipient['name'],
            'shop_url' => route('product.byCategory'),
            'unsubscribe_url' => $this->audience->unsubscribeUrl($recipient['token']),
            'reduction' => $promotion->reduction_percent.'%',
            'end_date' => $promotion->date_end,
            'products' => $promotion->products->map(fn (Product $product): array => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'reduced_price' => $product->reduce_price,
                'image_url' => $product->image_url,
                'url' => route('product.detail', $product->slug),
                'badge' => "-{$promotion->reduction_percent}%",
            ])->all(),
        ];
    }
}
