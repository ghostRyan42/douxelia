<?php

namespace Tests\Regression;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Non-régression : chaque route essentielle de la boutique doit continuer à
 * répondre correctement, quelle que soit la version.
 *
 * Un échec ici signale qu'un parcours utilisateur complet est cassé.
 */
class EssentialRoutesTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();

        $category = Category::factory()->create();
        $this->product = Product::factory()->create(['category_id' => $category->id, 'stock' => 10]);
        ProductDetails::factory()->create(['product_id' => $this->product->id]);
        Review::factory()->create(['product_id' => $this->product->id]);
        Promotion::factory()->create();
    }

    // --- Pages publiques --------------------------------------------------

    public static function publicPages(): array
    {
        return [
            'accueil' => ['/home', 'Home'],
            'catalogue' => ['/product/bycategory', 'Product/ByCategory'],
            'à propos' => ['/aboutUs', 'AboutUs'],
            'conditions générales' => ['/conditionsGenerales', 'CondUtilisation'],
            'recherche' => ['/search/integral?q=test', 'Product/Search'],
        ];
    }

    #[DataProvider('publicPages')]
    public function test_les_pages_publiques_repondent_et_rendent_leur_composant(string $url, string $component): void
    {
        $this->get($url)
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component($component));
    }

    public function test_la_fiche_produit_repond(): void
    {
        $this->get('/product/detail/'.$this->product->slug)
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Product/Detail'));
    }

    // --- Écrans d'authentification ---------------------------------------

    public static function authPages(): array
    {
        return [
            'connexion' => ['/login', 'Auth/Login'],
            'inscription' => ['/register', 'Auth/Register'],
            'mot de passe oublié' => ['/forgot-password', 'Auth/ForgotPassword'],
            'réinitialisation' => ['/reset-password/jeton', 'Auth/ResetPassword'],
        ];
    }

    #[DataProvider('authPages')]
    public function test_les_ecrans_d_authentification_repondent(string $url, string $component): void
    {
        $this->get($url)
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component($component));
    }

    // --- Espace client ----------------------------------------------------

    public static function clientPages(): array
    {
        return [
            'panier' => ['/cart/details', 'Cart/Index'],
            'favoris' => ['/wishlist/details', 'Favorite/Index'],
            'validation de commande' => ['/order/check-out', 'Order/Index'],
            'mes commandes' => ['/order/list', 'Order/UserOrders'],
            'vérification e-mail' => ['/email/verify', 'Auth/VerifyEmail'],
        ];
    }

    #[DataProvider('clientPages')]
    public function test_les_pages_client_repondent(string $url, string $component): void
    {
        $user = $this->client();
        Cart::factory()->create(['user_id' => $user->id, 'product_id' => $this->product->id]);
        Favorite::factory()->create(['user_id' => $user->id, 'product_id' => $this->product->id]);
        Order::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get($url)
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component($component));
    }

    public static function clientJsonEndpoints(): array
    {
        return [
            'compteur panier' => ['/cart/count'],
            'contenu panier' => ['/cart/contents'],
            'contenu favoris' => ['/wishlist/contents'],
            'notifications' => ['/notifications/get-all-json'],
        ];
    }

    #[DataProvider('clientJsonEndpoints')]
    public function test_les_points_d_entree_json_du_client_repondent(string $url): void
    {
        $this->actingAs($this->client())->getJson($url)->assertOk();
    }

    // --- Back-office ------------------------------------------------------

    public static function adminPages(): array
    {
        return [
            'tableau de bord' => ['/admin/dashboard'],
            'catégories' => ['/admin/categories'],
            'nouvelle catégorie' => ['/admin/categories/create'],
            'produits' => ['/admin/products'],
            'nouveau produit' => ['/admin/products/create'],
            'commandes' => ['/admin/orders'],
            'utilisateurs' => ['/admin/users'],
            'nouvel utilisateur' => ['/admin/users/create'],
            'avis' => ['/admin/reviews'],
            'promotions' => ['/admin/promotions'],
            'nouvelle promotion' => ['/admin/promotions/create'],
            'messages' => ['/admin/messages'],
            'configurations' => ['/admin/configurations'],
            'filtres catalogue' => ['/admin/catalog-filters'],
            'nouveau filtre' => ['/admin/catalog-filters/create'],
            "mode d'emploi" => ['/admin/documentation'],
            'connexion admin' => ['/admin/login'],
        ];
    }

    #[DataProvider('adminPages')]
    public function test_les_ecrans_du_back_office_repondent(string $url): void
    {
        $this->actingAs($this->admin())->get($url)->assertOk();
    }

    public static function adminJsonEndpoints(): array
    {
        return [
            'stats temps réel' => ['/admin/dashboard/realtime-stats'],
            'données journalières' => ['/admin/dashboard/daily-data/1'],
        ];
    }

    #[DataProvider('adminJsonEndpoints')]
    public function test_les_apis_du_back_office_repondent(string $url): void
    {
        $this->actingAs($this->admin())->getJson($url)->assertOk();
    }

    // --- Cloisonnement ----------------------------------------------------

    public static function protectedClientUrls(): array
    {
        return [
            ['/cart/details'], ['/wishlist/details'], ['/order/list'],
            ['/order/check-out'], ['/notifications/get-all-json'],
        ];
    }

    #[DataProvider('protectedClientUrls')]
    public function test_les_pages_client_restent_protegees(string $url): void
    {
        $this->get($url)->assertRedirect('/login');
    }

    public static function protectedAdminUrls(): array
    {
        return [
            ['/admin/dashboard'], ['/admin/products'], ['/admin/orders'],
            ['/admin/users'], ['/admin/catalog-filters'],
        ];
    }

    #[DataProvider('protectedAdminUrls')]
    public function test_le_back_office_reste_protege_des_clients(string $url): void
    {
        $this->actingAs($this->client())->get($url)->assertRedirect('/admin/login');
    }

    // --- Cohérence des routes nommées ------------------------------------

    public function test_toutes_les_routes_nommees_historiques_existent(): void
    {
        $expected = [
            'home', 'product.byCategory', 'product.detail', 'search', 'integralsearch',
            'condGen', 'aboutUs', 'aboutUs.message',
            'admin.login.form', 'admin.login', 'admin.logout',
            'verification.notice', 'verification.verify', 'verification.send',
            'newsletter.subscribe', 'newsletter.unsubscribe', 'newsletter.unsubscribe.user',
            'cart.add', 'cart.remove', 'cart.update-quantity', 'cart.count', 'cart.index',
            'wishlist.add', 'wishlist.remove', 'wishlist.check', 'wishlist.index',
            'order.client', 'order.liste', 'order.store_client', 'order.canceled_order',
            'reviews.rating',
            'notifications.getall', 'notifications.getalljson', 'notifications.markasread',
            'notifications.mark-all-asread', 'notifications.delete', 'notifications.deleteAll',
            'admin.dashboard', 'admin.dashboard.daily-data', 'admin.dashboard.realtime-stats',
            'categories.index', 'products.index', 'orders.index', 'users.index',
            'reviews.index', 'promotions.index', 'messages.index',
            'admin.promotions.toggle', 'users.toggleStatus',
            'configurations.index', 'configurations.updateAll',
            'ai.prod_desc', 'ai.categ_desc', 'admin.documentation',
        ];

        $registered = collect(app('router')->getRoutes())->map->getName()->filter()->all();

        foreach ($expected as $name) {
            $this->assertContains($name, $registered, "La route nommée [{$name}] a disparu.");
        }
    }
}
