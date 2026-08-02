<?php

namespace App\Providers;

use App\Models\Config;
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
        //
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
