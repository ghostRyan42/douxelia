<?php

namespace Tests\Regression;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\CatalogFilter;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Promotion;
use App\Models\User;
use App\Notifications\CommandeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Non-régression : les parcours de bout en bout qui font vivre la boutique.
 * Chacun enchaîne plusieurs écrans, comme un vrai utilisateur.
 */
class CriticalJourneysTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    public function test_parcours_complet_d_achat_de_la_vitrine_a_la_commande(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id, 'price' => 25000, 'stock' => 10]);
        ProductDetails::factory()->create(['product_id' => $product->id]);

        // 1. Le visiteur consulte la boutique puis la fiche produit.
        $this->get(route('home'))->assertOk();
        $this->get(route('product.byCategory'))->assertOk();
        $this->get(route('product.detail', $product->slug))->assertOk();

        // 2. Il crée un compte.
        $this->post('/register', [
            'name' => 'Awa',
            'last_name' => 'Koné',
            'email' => 'awa@example.test',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ])->assertRedirect();

        $client = User::where('email', 'awa@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($client);

        // 3. Il remplit son panier.
        $this->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertOk()
            ->assertJson(['cart_count' => 2]);

        $this->get(route('cart.index'))->assertOk();

        // 4. Il valide sa commande.
        $this->post(route('order.store_client'), [
            'last_name' => 'Koné',
            'name' => 'Awa',
            'phone' => '0102030405',
            'address_line1' => 'Rue des Jardins',
            'commune' => 'Cocody',
            'paymentMethod' => 'cash_on_delivery',
            'total_amount' => 51500,
        ])->assertSessionHas('success');

        $order = Order::where('user_id', $client->id)->firstOrFail();

        $this->assertSame(OrderStatus::PENDING, $order->status);
        $this->assertSame(0, Cart::where('user_id', $client->id)->count());
        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());

        // 5. Il retrouve sa commande dans son espace.
        $this->get(route('order.liste'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->has('orders.data', 1));

        // 6. L'admin la valide, le client est notifié.
        $this->actingAs($admin)
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value])
            ->assertRedirect(route('orders.show', $order->id));

        $this->assertSame(OrderStatus::PROCESSING, $order->fresh()->status);
        $this->assertSame(1, $client->fresh()->unreadNotifications()->count());

        // La validation engage la marchandise : le stock suit.
        $this->assertSame(8, $product->fresh()->stock);

        // 7. Le client note le produit acheté.
        $this->actingAs($client)
            ->postJson(route('reviews.rating'), ['product_id' => $product->id, 'rating' => 5, 'comment' => 'Parfait'])
            ->assertOk();

        $this->assertSame(5.0, (float) $product->fresh()->rating);
    }

    public function test_parcours_favoris_puis_panier(): void
    {
        $client = $this->client();
        $product = Product::factory()->create(['stock' => 5]);

        $this->actingAs($client)
            ->postJson(route('wishlist.add'), ['product_id' => $product->id])
            ->assertOk();

        $this->actingAs($client)
            ->getJson(route('wishlist.check', ['product_id' => $product->id]))
            ->assertJson(['in_wishlist' => true]);

        $this->actingAs($client)->get(route('wishlist.index'))
            ->assertInertia(fn ($page) => $page->has('favorites', 1));

        $this->actingAs($client)
            ->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertOk();

        $this->actingAs($client)
            ->postJson(route('wishlist.remove'), ['product_id' => $product->id])
            ->assertOk();

        $this->actingAs($client)->getJson(route('wishlist.contents'))->assertJsonCount(0, 'favorites');
        $this->actingAs($client)->getJson(route('cart.contents'))->assertJsonCount(1, 'cartDetails');
    }

    public function test_parcours_annulation_de_commande(): void
    {
        $client = $this->client();
        $order = Order::factory()->create(['user_id' => $client->id]);

        $this->actingAs($client)
            ->post(route('order.canceled_order', $order->id), ['cancelled_reason' => 'Délai trop long'])
            ->assertRedirect(route('order.liste'));

        $this->assertSame(OrderStatus::CANCELED, $order->fresh()->status);
    }

    public function test_parcours_admin_de_la_creation_produit_a_la_promotion(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        // 1. Création du produit.
        $this->actingAs($admin)->post(route('products.store'), [
            'name' => 'Robe Émeraude',
            'category_id' => $category->id,
            'price' => 40000,
            'stock' => 6,
            'product_status' => 'new_arrival',
            'status' => 'active',
            'image_url' => 'https://cdn.test/robe.jpg',
            'sizes' => ['S', 'M'],
            'colors' => ['Vert'],
        ])->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Robe Émeraude')->firstOrFail();

        // 2. Il est visible dans la boutique.
        $this->get(route('product.detail', $product->slug))->assertOk();

        // 3. Mise en promotion.
        $promotion = Promotion::factory()->create(['reduction_percent' => 25]);

        $this->actingAs($admin)->put(route('promotions.update', $promotion->id), [
            'libelle' => 'Soldes',
            'reduction_percent' => 25,
            'date_start' => now()->toDateString(),
            'date_end' => now()->addWeek()->toDateString(),
            'is_active' => '1',
            'products_to_add' => json_encode([$product->id]),
        ])->assertRedirect(route('promotions.index'));

        $this->assertEquals(30000, $product->fresh()->reduce_price);

        // 4. Le prix réduit remonte sur la page d'accueil.
        $this->get(route('home'))
            ->assertInertia(fn ($page) => $page->has('promotedProducts', 1));
    }

    public function test_parcours_admin_de_configuration_des_filtres(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        foreach ([['Rouge', 'S'], ['Bleu', 'M']] as [$color, $size]) {
            $product = Product::factory()->create(['category_id' => $category->id]);
            ProductDetails::factory()->create([
                'product_id' => $product->id, 'colors' => [$color], 'sizes' => [$size],
            ]);
        }

        // 1. Par défaut, les filtres métier sont proposés.
        $this->get(route('product.byCategory'))
            ->assertInertia(fn ($page) => $page->has('filters'));

        // 2. L'admin restaure puis personnalise la configuration.
        $this->actingAs($admin)->post(route('catalog-filters.restore-defaults'));

        $couleur = CatalogFilter::where('key', 'couleur')->firstOrFail();

        $this->actingAs($admin)->put(route('catalog-filters.update', $couleur), [
            'key' => 'couleur',
            'label' => 'Nuance',
            'source' => CatalogFilter::SOURCE_COLOR,
            'position' => 1,
            'is_active' => '1',
            'is_multiple' => '1',
        ]);

        // 3. Le nouveau libellé arrive dans la boutique.
        $this->get(route('product.byCategory'))
            ->assertInertia(fn ($page) => $page->where('filters.0.label', 'Nuance'));

        // 4. Désactivé, le filtre disparaît de la boutique.
        $this->actingAs($admin)->post(route('catalog-filters.toggle', $couleur));

        $filters = $this->get(route('product.byCategory'))->viewData('page')['props']['filters'];

        $this->assertNotContains('couleur', collect($filters)->pluck('key')->all());
        $this->assertFalse(
            CatalogFilter::configured()->contains(fn ($filter) => $filter['key'] === 'couleur')
        );
    }

    public function test_parcours_de_connexion_et_deconnexion(): void
    {
        $user = $this->client(['password' => Hash::make('motdepasse123')]);

        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => $user->email, 'password' => 'motdepasse123']);
        $this->assertAuthenticatedAs($user);

        $this->get(route('home'))
            ->assertInertia(fn ($page) => $page->where('auth.isLoggedIn', true));

        $this->post('/logout');
        $this->assertGuest();

        $this->get(route('home'))
            ->assertInertia(fn ($page) => $page->where('auth.isLoggedIn', false));
    }

    public function test_les_notifications_restent_cloisonnees_entre_utilisateurs(): void
    {
        $client = $this->client();
        $autre = $this->client();

        $client->notify(new CommandeNotification(Order::factory()->create(), 'validation_commande'));

        $this->actingAs($autre)->getJson(route('notifications.getalljson'))->assertJsonCount(0, 'notifications');
        $this->actingAs($client)->getJson(route('notifications.getalljson'))->assertJsonCount(1, 'notifications');
    }
}
