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
        // La table peut ne pas encore exister (première installation, migrations en cours).
        $config = $this->app->runningInConsole() && ! Schema::hasTable('configs')
            ? null
            : rescue(fn () => Config::first(), null, false);

        View::share('config', $config);
    }
}
