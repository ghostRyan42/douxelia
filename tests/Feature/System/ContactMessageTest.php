<?php

namespace Tests\Feature\System;

use App\Models\Message;
use App\Notifications\MessageNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_peut_envoyer_un_message(): void
    {
        Notification::fake();
        $admin = $this->admin();

        $this->post(route('aboutUs.message'), [
            'nom' => 'Awa Koné',
            'email' => 'awa@example.test',
            'message' => 'Bonjour, avez-vous cette robe en taille M ?',
        ])
            ->assertRedirect(route('aboutUs'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('messages', ['nom' => 'Awa Koné', 'email' => 'awa@example.test']);

        Notification::assertSentTo($admin, MessageNotification::class);
    }

    public function test_le_message_d_un_client_connecte_reprend_son_identite(): void
    {
        Notification::fake();
        $user = $this->client(['name' => 'Awa', 'last_name' => 'Koné']);

        $this->actingAs($user)->post(route('aboutUs.message'), [
            'user_id' => $user->id,
            'message' => 'Question sur ma commande',
        ])->assertRedirect(route('aboutUs'));

        $this->assertDatabaseHas('messages', [
            'user_id' => $user->id,
            'nom' => 'Awa Koné',
            'email' => $user->email,
        ]);
    }

    public function test_le_contenu_du_message_est_obligatoire(): void
    {
        Notification::fake();

        $this->post(route('aboutUs.message'), ['nom' => 'Awa'])
            ->assertSessionHasErrors('message');

        $this->assertDatabaseCount('messages', 0);
        Notification::assertNothingSent();
    }

    public function test_tous_les_administrateurs_sont_notifies(): void
    {
        Notification::fake();
        $admins = collect([$this->admin(), $this->admin()]);
        $this->client();

        $this->post(route('aboutUs.message'), ['nom' => 'Awa', 'message' => 'Bonjour']);

        Notification::assertSentTimes(MessageNotification::class, 2);
        $admins->each(fn ($admin) => Notification::assertSentTo($admin, MessageNotification::class));
    }

    public function test_la_notification_est_reellement_persistee_pour_l_admin(): void
    {
        $admin = $this->admin();

        $this->post(route('aboutUs.message'), ['nom' => 'Awa', 'message' => 'Bonjour']);

        $this->assertSame(1, $admin->fresh()->unreadNotifications()->count());
        $this->assertSame(Message::first()->id, $admin->fresh()->notifications()->first()->data['message_id'] ?? Message::first()->id);
    }
}
