<?php

namespace Tests\Feature\System;

use App\Models\Message;
use App\Models\Order;
use App\Notifications\CommandeNotification;
use App\Notifications\MessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_une_notification_de_commande_est_persistee_en_base(): void
    {
        $admin = $this->admin();
        $order = Order::factory()->create();

        $admin->notify(new CommandeNotification($order, 'commande_effectuee'));

        $this->assertSame(1, $admin->notifications()->count());

        $data = $admin->notifications()->first()->data;

        $this->assertSame($order->id, $data['commande_id']);
        $this->assertSame('commande_effectuee', $data['type']);
        $this->assertNotEmpty($data['message']);
    }

    public function test_la_notification_de_validation_pointe_vers_la_commande_du_client(): void
    {
        $client = $this->client();
        $order = Order::factory()->create(['user_id' => $client->id]);

        $client->notify(new CommandeNotification($order, 'validation_commande'));

        $this->assertStringContainsString('/order/list', $client->notifications()->first()->data['url']);
    }

    public function test_la_notification_de_message_porte_le_contenu_recu(): void
    {
        $admin = $this->admin();
        $message = Message::factory()->create(['nom' => 'Awa']);

        $admin->notify(new MessageNotification($message));

        $this->assertSame(1, $admin->notifications()->count());
    }

    public function test_les_notifications_non_lues_sont_exposees_en_json(): void
    {
        $user = $this->client();
        $user->notify(new CommandeNotification(Order::factory()->create(), 'commande_effectuee'));

        $this->actingAs($user)
            ->getJson(route('notifications.getalljson'))
            ->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonCount(1, 'notifications');
    }

    public function test_une_notification_peut_etre_marquee_comme_lue(): void
    {
        $user = $this->client();
        $user->notify(new CommandeNotification(Order::factory()->create(), 'commande_effectuee'));
        $notification = $user->notifications()->first();

        $this->actingAs($user)
            ->postJson(route('notifications.markasread', $notification->id))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());
    }

    public function test_marquer_une_notification_inconnue_renvoie_404(): void
    {
        $this->actingAs($this->client())
            ->postJson(route('notifications.markasread', 'identifiant-inconnu'))
            ->assertStatus(404);
    }

    public function test_toutes_les_notifications_peuvent_etre_marquees_comme_lues(): void
    {
        $user = $this->client();
        $order = Order::factory()->create();
        $user->notify(new CommandeNotification($order, 'commande_effectuee'));
        $user->notify(new CommandeNotification($order, 'validation_commande'));

        $this->actingAs($user)
            ->postJson(route('notifications.mark-all-asread'))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());
    }

    public function test_toutes_les_notifications_peuvent_etre_supprimees(): void
    {
        $user = $this->client();
        $user->notify(new CommandeNotification(Order::factory()->create(), 'commande_effectuee'));

        $this->actingAs($user)
            ->deleteJson(route('notifications.deleteAll'))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame(0, $user->fresh()->notifications()->count());
    }

    public function test_les_notifications_sont_partagees_a_toutes_les_pages_inertia(): void
    {
        $user = $this->client();
        $user->notify(new CommandeNotification(Order::factory()->create(), 'commande_effectuee'));

        $this->actingAs($user)
            ->get(route('home'))
            ->assertInertia(fn ($page) => $page->has('auth.notifications', 1));
    }

    public function test_les_routes_de_notification_exigent_une_authentification(): void
    {
        $this->get(route('notifications.getalljson'))->assertRedirect('/login');
        $this->post(route('notifications.mark-all-asread'))->assertRedirect('/login');
    }
}
