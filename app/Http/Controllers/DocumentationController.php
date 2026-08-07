<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\Product_status;
use App\Models\CatalogFilter;
use App\Models\Config;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\NewsletterAudience;

/**
 * Le mode d'emploi de la boutique, dans le back-office.
 *
 * La page n'est pas un texte figé : elle affiche à côté de chaque règle l'état
 * réel de la boutique. « Un article inactif n'apparaît pas en vitrine » se lit
 * autrement quand la ligne suivante indique qu'il y en a douze.
 */
class DocumentationController extends Controller
{
    public function index()
    {
        return view('admin.documentation', [
            'etat' => $this->etat(),
            'productStatuses' => Product_status::cases(),
            'orderStatuses' => OrderStatus::cases(),
            'filterSources' => CatalogFilter::sources(),
            'filtresActifs' => CatalogFilter::configured(),
            'newsletterRate' => (int) config('newsletter.rate_per_minute', 20),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function etat(): array
    {
        $now = now();

        return [
            'produits' => Product::count(),
            'produits_actifs' => Product::where('status', 'active')->count(),
            'produits_inactifs' => Product::where('status', '!=', 'active')->count(),
            'ruptures' => Product::where('status', 'active')->where('stock', '<=', 0)->count(),

            'promotions' => Promotion::count(),
            'promotions_en_cours' => Promotion::where('is_active', true)
                ->where('date_start', '<=', $now)
                ->where('date_end', '>=', $now)
                ->count(),
            'promotions_programmees' => Promotion::where('is_active', true)
                ->where('date_start', '>', $now)
                ->count(),
            'articles_remises' => Product::whereHas('activePromotion')->count(),

            'filtres_enregistres' => CatalogFilter::count(),
            'filtres_actifs' => CatalogFilter::where('is_active', true)->count(),

            'abonnes' => rescue(fn () => app(NewsletterAudience::class)->count(), 0, false),

            // Les intégrations facultatives : dire ce qui est branché évite de
            // documenter une fonctionnalité que personne n'a activée.
            'ia_configuree' => filled(config('services.openrouter.key')),
            'ia_modele' => config('services.openrouter.model'),
            'bot_configure' => filled(config('commerce-bot.telegram.token')),
            'bot_admins' => count((array) config('commerce-bot.admins', [])),
            'phrases_libres' => (bool) config('commerce-bot.intent.enabled', true),
            'phrases_modele' => (bool) config('commerce-bot.intent.model_fallback', false),

            'sections_configurees' => rescue(fn () => Config::count(), 0, false),
        ];
    }
}
