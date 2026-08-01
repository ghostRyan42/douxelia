<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template loaded on the first page visit.
     */
    protected $rootView = 'layouts.inertia';

    /**
     * Routes pré-rendues côté serveur : uniquement les pages publiques, pour le
     * SEO. Les pages authentifiées (panier, commandes, favoris) et les écrans
     * d'authentification restent rendus côté client.
     */
    private const SSR_ROUTES = [
        'home',
        'product.byCategory',
        'product.detail',
        'integralsearch',
        'condGen',
        'aboutUs',
    ];

    public function handle(Request $request, \Closure $next)
    {
        config(['inertia.ssr.enabled' => config('inertia.ssr.enabled')
            && in_array($request->route()?->getName(), self::SSR_ROUTES, true)]);

        return parent::handle($request, $next);
    }

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props shared by default on every page.
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => [
                'user'        => $request->user(),
                'isLoggedIn'  => $request->user() !== null,
                'notifications' => fn () => $request->user()
                    ? $request->user()->unreadNotifications->map(fn ($n) => [
                        'id'         => $n->id,
                        'type'       => $n->type,
                        'data'       => $n->data,
                        'read_at'    => $n->read_at,
                        'created_at' => $n->created_at,
                    ])
                    : [],
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error'   => $request->session()->get('error'),
                'message' => $request->session()->get('message'),
                'warning' => $request->session()->get('warning'),
            ],
            'siteConfig' => fn () => $this->getSiteConfig(),
        ]);
    }

    private function getSiteConfig(): array
    {
        try {
            $config = \App\Models\Config::first();
            if (! $config) {
                return [];
            }

            return [
                'preloader'           => $config->getLabelNumero('preloader'),
                'first_banner'        => $config->getLabelNumero('first_banner'),
                'service_description' => $config->getLabelNumero('service_description'),
                'categ_description'   => $config->getLabelNumero('categ_description'),
                'product_description' => $config->getLabelNumero('product_description'),
                'lastest_prods'       => $config->getLabelNumero('lastest_prods'),
                'deal_of_week'        => $config->getLabelNumero('deal_of_week'),
                'connexion_msg'       => $config->getLabelNumero('connexion_msg'),
            ];
        } catch (\Exception $e) {
            return [];
        }
    }
}
