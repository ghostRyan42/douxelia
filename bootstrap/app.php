<?php

use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // L'application tourne derrière le nginx de l'hôte. Sans cela, Laravel
        // ignore X-Forwarded-Proto : les URLs générées restent en http, ce qui
        // provoque du contenu mixte et casse les cookies sécurisés.
        // Le conteneur n'écoute que sur la boucle locale, seul ce proxy peut
        // donc l'atteindre.
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'admin' => AdminAuth::class,
        ]);
        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
