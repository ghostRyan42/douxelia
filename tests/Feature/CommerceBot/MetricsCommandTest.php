<?php

namespace Tests\Feature\CommerceBot;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Contracts\MetricsPort;
use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Telegram\Update;
use Douxelia\CommerceBot\Tests\Support\SpyTelegram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Le récapitulatif envoyé dans Telegram s'appuie sur les mêmes chiffres que le
 * tableau de bord : c'est la garantie qu'ils ne divergeront pas.
 */
class MetricsCommandTest extends TestCase
{
    use RefreshDatabase;

    private SpyTelegram $telegram;
    private Bot $bot;

    protected function setUp(): void
    {
        parent::setUp();

        config(['commerce-bot.admins' => [42 => 'Awa']]);

        $this->telegram = new SpyTelegram();
        $this->app->instance(TelegramGateway::class, $this->telegram);
        $this->bot = $this->app->make(Bot::class);
    }

    private function command(string $text): Update
    {
        return Update::fromPayload([
            'update_id' => random_int(1, 1_000_000),
            'message' => ['chat' => ['id' => 7], 'from' => ['id' => 42], 'text' => $text],
        ]);
    }

    public function test_le_recapitulatif_reprend_le_chiffre_d_affaires_reel(): void
    {
        Order::factory()->create(['total_price' => 45000, 'created_at' => now()->subDay()]);

        $this->bot->handle($this->command('/chiffres'));

        $this->assertTrue($this->telegram->saidSomethingContaining('45 000 F'));
        $this->assertTrue($this->telegram->saidSomethingContaining('Commandes : 1'));
    }

    public function test_le_recapitulatif_signale_les_articles_qui_stagnent(): void
    {
        Product::factory()->create(['name' => 'Sac oublié', 'stock' => 6]);

        $this->bot->handle($this->command('/chiffres'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Sac oublié'));
        $this->assertTrue($this->telegram->saidSomethingContaining('jamais vendu'));
    }

    public function test_le_recapitulatif_remonte_les_meilleures_ventes(): void
    {
        $produit = Product::factory()->create(['name' => 'Robe Émeraude']);
        $order = Order::factory()->create(['created_at' => now()->subDay()]);
        OrderItem::factory()->create([
            'order_id' => $order->id, 'product_id' => $produit->id, 'quantity' => 3, 'price' => 90000,
        ]);

        $this->bot->handle($this->command('/chiffres'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Robe Émeraude — 3 vendu(s)'));
    }

    public function test_la_fenetre_est_reglable_depuis_la_commande(): void
    {
        Order::factory()->create(['total_price' => 10000, 'created_at' => now()->subDays(20)]);

        $this->bot->handle($this->command('/chiffres 7'));

        // La commande d'il y a 20 jours sort de la fenêtre de 7 jours.
        $this->assertTrue($this->telegram->saidSomethingContaining('Activité sur 7 jours'));
        $this->assertTrue($this->telegram->saidSomethingContaining("Chiffre d'affaires : 0 F"));
    }

    public function test_le_recapitulatif_fonctionne_sur_une_boutique_vide(): void
    {
        $this->bot->handle($this->command('/chiffres'));

        $this->assertTrue($this->telegram->saidSomethingContaining("Chiffre d'affaires : 0 F"));
    }

    public function test_la_commande_est_reservee_aux_administrateurs(): void
    {
        $update = Update::fromPayload([
            'update_id' => 999,
            'message' => ['chat' => ['id' => 7], 'from' => ['id' => 111], 'text' => '/chiffres'],
        ]);

        $this->bot->handle($update);

        $this->assertTrue($this->telegram->saidSomethingContaining('réservé'));
        $this->assertFalse($this->telegram->saidSomethingContaining("Chiffre d'affaires"));
    }
}
