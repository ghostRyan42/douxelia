<?php

namespace Tests\Feature\Client;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Le stock, de la commande à la validation.
 *
 * Une commande en attente n'immobilise rien : c'est la validation qui retire
 * la marchandise, et l'annulation qui la rend. Entre les deux, aucune écriture
 * ne doit pouvoir faire passer le stock sous zéro ni le retirer deux fois.
 */
class OrderStockTest extends TestCase
{
    use RefreshDatabase;

    private function panier(Product $product, int $quantity = 2): \App\Models\User
    {
        $client = $this->client();

        Cart::create([
            'user_id' => $client->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);

        return $client;
    }

    private function commander(\App\Models\User $client)
    {
        return $this->actingAs($client)->post(route('order.store_client'), [
            'last_name' => 'Koné',
            'name' => 'Awa',
            'phone' => '0102030405',
            'address_line1' => 'Rue des Jardins',
            'paymentMethod' => 'cash_on_delivery',
        ]);
    }

    private function commandeAvec(Product $product, int $quantity = 2): Order
    {
        $order = Order::factory()->create(['user_id' => $this->client()->id]);

        OrderItem::factory()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);

        return $order;
    }

    // --- validation du panier ------------------------------------------------

    public function test_commander_n_immobilise_pas_encore_le_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);

        $this->commander($this->panier($product))->assertSessionHas('success');

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertNull(Order::first()->stock_applied_at);
    }

    public function test_un_stock_devenu_insuffisant_bloque_la_commande(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $client = $this->panier($product, quantity: 3);

        // Le stock fond entre le remplissage du panier et la commande.
        $product->update(['stock' => 1]);

        $this->commander($client)->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, Cart::where('user_id', $client->id)->count(), 'Le panier doit être conservé.');
    }

    public function test_un_article_retire_de_la_vente_bloque_la_commande(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $client = $this->panier($product);

        $product->update(['status' => 'inactive']);

        $this->commander($client)->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_les_lignes_d_un_meme_article_se_cumulent(): void
    {
        $product = Product::factory()->create(['stock' => 3]);
        $client = $this->panier($product, quantity: 2);

        // Même article, autre taille : deux lignes, quatre exemplaires.
        Cart::create([
            'user_id' => $client->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'size' => 'M',
        ]);

        $this->commander($client)->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_un_panier_vide_ne_cree_pas_de_commande(): void
    {
        $this->commander($this->client())->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 0);
    }

    // --- validation par l'administration -------------------------------------

    public function test_valider_une_commande_retire_le_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $order = $this->commandeAvec($product, quantity: 2);

        $this->actingAs($this->admin())
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value])
            ->assertRedirect(route('orders.show', $order->id));

        $this->assertSame(3, $product->fresh()->stock);
        $this->assertNotNull($order->fresh()->stock_applied_at);
    }

    public function test_le_stock_n_est_jamais_retire_deux_fois(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $order = $this->commandeAvec($product, quantity: 2);
        $admin = $this->admin();

        foreach ([OrderStatus::PROCESSING, OrderStatus::PAID, OrderStatus::SHIPPED, OrderStatus::DELIVERED] as $statut) {
            $this->actingAs($admin)->put(route('orders.update', $order->id), ['status' => $statut->value]);
        }

        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_une_validation_sans_marchandise_est_refusee(): void
    {
        $product = Product::factory()->create(['stock' => 1]);
        $order = $this->commandeAvec($product, quantity: 4);

        $this->actingAs($this->admin())
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value])
            ->assertSessionHas('error');

        // Ni stock entamé, ni statut changé : la commande reste à traiter.
        $this->assertSame(1, $product->fresh()->stock);
        $this->assertSame(OrderStatus::PENDING, $order->fresh()->status);
        $this->assertNull($order->fresh()->stock_applied_at);
    }

    public function test_le_message_de_refus_nomme_l_article_et_le_manque(): void
    {
        $product = Product::factory()->create(['name' => 'Robe Émeraude', 'stock' => 1]);
        $order = $this->commandeAvec($product, quantity: 4);

        $this->actingAs($this->admin())
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value]);

        $message = session('error');

        $this->assertStringContainsString('Robe Émeraude', $message);
        $this->assertStringContainsString('4 demandé(s)', $message);
        $this->assertStringContainsString('1 en stock', $message);
    }

    public function test_un_statut_inconnu_est_refuse(): void
    {
        $order = $this->commandeAvec(Product::factory()->create(['stock' => 5]));

        $this->actingAs($this->admin())
            ->put(route('orders.update', $order->id), ['status' => 'expedie_peut_etre'])
            ->assertSessionHasErrors('status');
    }

    public function test_une_commande_creee_a_la_main_porte_un_statut_lisible(): void
    {
        $client = $this->client();

        // « completed » était proposé par le formulaire sans exister dans
        // l'énumération : la commande devenait illisible partout ensuite.
        $this->actingAs($this->admin())
            ->post(route('orders.store'), [
                'user_id' => $client->id,
                'status' => 'completed',
                'total_price' => 1000,
            ])
            ->assertSessionHasErrors('status');

        $this->actingAs($this->admin())
            ->post(route('orders.store'), [
                'user_id' => $client->id,
                'status' => OrderStatus::PENDING->value,
                'total_price' => 1000,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(OrderStatus::PENDING, Order::latest('id')->first()->status);
    }

    // --- retours -------------------------------------------------------------

    public function test_annuler_une_commande_validee_rend_le_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $order = $this->commandeAvec($product, quantity: 2);
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value]);
        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($admin)->put(route('orders.update', $order->id), ['status' => OrderStatus::CANCELED->value]);

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertNull($order->fresh()->stock_applied_at);
    }

    public function test_annuler_une_commande_jamais_validee_ne_cree_pas_de_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $order = $this->commandeAvec($product, quantity: 2);

        $this->actingAs($this->admin())
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::CANCELED->value]);

        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_repasser_en_attente_libere_la_marchandise(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $order = $this->commandeAvec($product, quantity: 2);
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value]);
        $this->actingAs($admin)->put(route('orders.update', $order->id), ['status' => OrderStatus::PENDING->value]);

        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_l_annulation_par_le_client_rend_aussi_le_stock(): void
    {
        $product = Product::factory()->create(['stock' => 5]);
        $client = $this->client();

        $order = Order::factory()->create(['user_id' => $client->id]);
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($this->admin())
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value]);

        $this->actingAs($client)
            ->post(route('order.canceled_order', $order->id), ['cancelled_reason' => 'Trop long'])
            ->assertRedirect(route('order.liste'));

        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_un_client_ne_peut_pas_annuler_la_commande_d_un_autre(): void
    {
        $order = Order::factory()->create(['user_id' => $this->client()->id]);
        $intrus = $this->client(['email' => 'intrus@example.test']);

        $this->actingAs($intrus)
            ->post(route('order.canceled_order', $order->id), ['cancelled_reason' => 'Pour voir'])
            ->assertForbidden();

        $this->assertSame(OrderStatus::PENDING, $order->fresh()->status);
    }
}
