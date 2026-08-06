<?php

namespace App\Providers;

use App\CommerceBot\DouxeliaCatalogAdapter;
use App\CommerceBot\DouxeliaMetricsAdapter;
use App\CommerceBot\DouxeliaNewsletterAdapter;
use App\CommerceBot\DouxeliaPromotionAdapter;
use App\CommerceBot\OpenRouterDescriptionWriter;
use App\CommerceBot\OpenRouterIntentReader;
use App\Models\Config;
use Douxelia\CommerceBot\Contracts\CatalogPort;
use Douxelia\CommerceBot\Contracts\DescriptionWriter;
use Douxelia\CommerceBot\Contracts\IntentReader;
use Douxelia\CommerceBot\Contracts\MetricsPort;
use Douxelia\CommerceBot\Contracts\NewsletterPort;
use Douxelia\CommerceBot\Contracts\PromotionPort;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Le module Telegram ne connaît de la boutique que ces contrats ;
        // c'est ici que Douxelia dit comment ils se réalisent chez elle.
        $this->app->bind(CatalogPort::class, DouxeliaCatalogAdapter::class);
        $this->app->bind(MetricsPort::class, DouxeliaMetricsAdapter::class);
        $this->app->bind(NewsletterPort::class, DouxeliaNewsletterAdapter::class);
        $this->app->bind(PromotionPort::class, DouxeliaPromotionAdapter::class);
        $this->app->bind(DescriptionWriter::class, OpenRouterDescriptionWriter::class);

        // Lecteur de secours pour les phrases que les règles du module ne
        // comprennent pas. Il n'est consulté que si COMMERCE_BOT_INTENT_MODEL
        // l'autorise : sans cela, aucune phrase ne déclenche d'appel payant.
        $this->app->bind(IntentReader::class, OpenRouterIntentReader::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        $this->app['router']->aliasMiddleware('auth:admin', \App\Http\Middleware\AdminAuth::class);

        // La base peut être injoignable au démarrage : première installation,
        // migrations en cours, ou `composer install` qui déclenche
        // `package:discover` avant qu'un .env ne soit en place. Y compris
        // `Schema::hasTable()` lève dans ce cas : tout doit être protégé.
        $config = rescue(
            fn () => Schema::hasTable('configs') ? Config::first() : null,
            null,
            false
        );

        View::share('config', $config);
    }
}
