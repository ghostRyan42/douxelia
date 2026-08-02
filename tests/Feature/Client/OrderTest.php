<?php

namespace Tests\Feature\Client;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Notifications\CommandeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'last_name' => 'Koné',
            'name' => 'Awa',
            'company_name' => null,
            'phone' => '0102030405',
            'address_line1' => 'Rue des Jardins',
            'commune' => 'Cocody',
            'order_notes' => 'Livrer le matin',
            'paymentMethod' => 'cash_on_delivery',
            'total_amount' => 51500,
        ], $overrides);
    }

    public function test_la_page_de_validation_affiche_le_panier(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['price' => 12000]);
        Cart::factory()->create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($user)
            ->get(route('order.client'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Order/Index')
                ->has('cartDetails', 1)
                ->where('subtotal', 24000)
                ->has('user')
            );
    }

    public function test_une_commande_est_enregistree_depuis_le_panier(): void
    {
        Notification::fake();

        $user = $this->client();
        $admin = $this->admin();
        $product = Product::factory()->create(['price' => 25000, 'stock' => 5]);
        Cart::factory()->create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($user)
            ->post(route('order.store_client'), $this->validPayload())
            ->assertRedirect(route('order.client'))
            ->assertSessionHas('success');

        $order = Order::where('user_id', $user->id)->first();

        $this->assertNotNull($order);
        $this->assertSame(OrderStatus::PENDING, $order->status);
        $this->assertEquals(51500, $order->total_price);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 2,
        ]);

        Notification::assertSentTo($admin, CommandeNotification::class);
    }

    public function test_la_commande_vide_le_panier_et_enregistre_les_coordonnees(): void
    {
        Notification::fake();

        $user = $this->client();
        Cart::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post(route('order.store_client'), $this->validPayload());

        $this->assertSame(0, Cart::where('user_id', $user->id)->count());
        $this->assertDatabaseHas('user_details', [
            'user_id' => $user->id, 'phone' => '0102030405', 'address_line2' => 'Cocody',
        ]);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Awa', 'last_name' => 'Koné']);
    }

    public function test_la_commande_valide_les_champs_obligatoires(): void
    {
        $user = $this->client();
        Cart::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('order.store_client'), [])
            ->assertSessionHasErrors(['last_name', 'name', 'phone', 'address_line1', 'paymentMethod']);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_la_liste_des_commandes_est_rendue_avec_ses_compteurs(): void
    {
        $user = $this->client();
        Order::factory()->count(2)->create(['user_id' => $user->id]);
        Order::factory()->status(OrderStatus::DELIVERED)->create(['user_id' => $user->id]);
        Order::factory()->create();

        $this->actingAs($user)
            ->get(route('order.liste'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Order/UserOrders')
                ->has('orders.data', 3)
                ->where('statusCounts.all', 3)
                ->where('statusCounts.pending', 2)
                ->where('statusCounts.delivered', 1)
            );
    }

    public function test_la_liste_des_commandes_peut_etre_filtree_par_statut(): void
    {
        $user = $this->client();
        Order::factory()->create(['user_id' => $user->id]);
        Order::factory()->status(OrderStatus::SHIPPED)->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('order.liste', ['status' => 'shipped']))
            ->assertInertia(fn (Assert $page) => $page->has('orders.data', 1));
    }

    public function test_la_liste_des_commandes_peut_etre_recherchee_par_produit(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['name' => 'Robe Émeraude']);
        $order = Order::factory()->create(['user_id' => $user->id]);
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $product->id]);
        Order::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('order.liste', ['search' => 'Émeraude']))
            ->assertInertia(fn (Assert $page) => $page->has('orders.data', 1));
    }

    public function test_une_commande_peut_etre_annulee_avec_un_motif(): void
    {
        $user = $this->client();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->post(route('order.canceled_order', $order->id), ['cancelled_reason' => 'Changement d\'avis'])
            ->assertRedirect(route('order.liste'))
            ->assertSessionHas('success');

        $order->refresh();

        $this->assertSame(OrderStatus::CANCELED, $order->status);
        $this->assertSame("Changement d'avis", $order->cancelled_reason);
    }

    public function test_un_client_ne_voit_que_ses_propres_commandes(): void
    {
        Order::factory()->count(3)->create();

        $this->actingAs($this->client())
            ->get(route('order.liste'))
            ->assertInertia(fn (Assert $page) => $page->has('orders.data', 0));
    }
}
