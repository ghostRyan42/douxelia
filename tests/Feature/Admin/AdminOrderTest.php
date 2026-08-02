<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\CommandeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): static
    {
        return $this->actingAs($this->admin());
    }

    public function test_la_liste_des_commandes_affiche_les_statistiques(): void
    {
        Order::factory()->count(2)->create();
        Order::factory()->status(OrderStatus::PROCESSING)->create();

        $this->actingAsAdmin()
            ->get(route('orders.index'))
            ->assertOk()
            ->assertViewHas('totalOrders', 3)
            ->assertViewHas('pendingOrders', 2)
            ->assertViewHas('processingOrders', 1);
    }

    public function test_les_commandes_peuvent_etre_filtrees_par_statut(): void
    {
        Order::factory()->create();
        Order::factory()->status(OrderStatus::DELIVERED)->create();

        $this->actingAsAdmin()
            ->get(route('orders.index', ['status' => 'delivered']))
            ->assertOk()
            ->assertViewHas('orders', fn ($orders) => $orders->total() === 1);
    }

    public function test_les_commandes_peuvent_etre_recherchees_par_client(): void
    {
        $user = User::factory()->create(['name' => 'Awa', 'last_name' => 'Koné']);
        Order::factory()->create(['user_id' => $user->id]);
        Order::factory()->create();

        $this->actingAsAdmin()
            ->get(route('orders.index', ['search' => 'Koné']))
            ->assertOk()
            ->assertViewHas('orders', fn ($orders) => $orders->total() === 1);
    }

    public function test_le_detail_d_une_commande_est_consultable(): void
    {
        $order = Order::factory()->create();
        OrderItem::factory()->create(['order_id' => $order->id]);

        $this->actingAsAdmin()->get(route('orders.show', $order->id))->assertOk();
    }

    public function test_valider_une_commande_notifie_le_client(): void
    {
        Notification::fake();

        $client = $this->client();
        $order = Order::factory()->create(['user_id' => $client->id]);

        $this->actingAsAdmin()
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value])
            ->assertRedirect(route('orders.show', $order->id))
            ->assertSessionHas('success');

        $this->assertSame(OrderStatus::PROCESSING, $order->fresh()->status);

        Notification::assertSentTo($client, CommandeNotification::class);
    }

    public function test_la_notification_de_validation_est_reellement_recue_par_le_client(): void
    {
        $client = $this->client();
        $order = Order::factory()->create(['user_id' => $client->id]);

        $this->actingAsAdmin()
            ->put(route('orders.update', $order->id), ['status' => OrderStatus::PROCESSING->value]);

        $notification = $client->fresh()->unreadNotifications()->first();

        $this->assertNotNull($notification);
        $this->assertSame('validation_commande', $notification->data['type']);
        $this->assertSame($order->id, $notification->data['commande_id']);
    }

    public function test_la_mise_a_jour_exige_un_statut(): void
    {
        $order = Order::factory()->create();

        $this->actingAsAdmin()
            ->put(route('orders.update', $order->id), [])
            ->assertSessionHasErrors('status');
    }

    public function test_une_commande_peut_etre_supprimee(): void
    {
        $order = Order::factory()->create();

        $this->actingAsAdmin()
            ->delete(route('orders.destroy', $order->id))
            ->assertRedirect(route('orders.index'));

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }
}
