<?php

namespace Tests\Feature\CommerceBot;

use Douxelia\CommerceBot\Laravel\Jobs\HandleTelegramUpdate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TelegramWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'secret-de-test';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'commerce-bot.telegram.token' => 'jeton-de-test',
            'commerce-bot.telegram.webhook_secret' => self::SECRET,
            'commerce-bot.queue' => true,
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'update_id' => 1,
            'message' => [
                'chat' => ['id' => 7],
                'from' => ['id' => 42],
                'text' => '/aide',
            ],
        ], $overrides);
    }

    private function url(): string
    {
        return '/'.config('commerce-bot.telegram.webhook_path');
    }

    public function test_une_mise_a_jour_signee_est_acceptee_et_mise_en_file(): void
    {
        Queue::fake();

        $this->withHeader('X-Telegram-Bot-Api-Secret-Token', self::SECRET)
            ->postJson($this->url(), $this->payload())
            ->assertOk();

        Queue::assertPushed(HandleTelegramUpdate::class);
    }

    public function test_une_mise_a_jour_sans_jeton_est_rejetee(): void
    {
        Queue::fake();

        $this->postJson($this->url(), $this->payload())->assertForbidden();

        Queue::assertNothingPushed();
    }

    public function test_un_mauvais_jeton_est_rejete(): void
    {
        Queue::fake();

        $this->withHeader('X-Telegram-Bot-Api-Secret-Token', 'mauvais')
            ->postJson($this->url(), $this->payload())
            ->assertForbidden();

        Queue::assertNothingPushed();
    }

    public function test_le_webhook_est_ferme_si_aucun_secret_n_est_configure(): void
    {
        Queue::fake();
        config(['commerce-bot.telegram.webhook_secret' => null]);

        $this->withHeader('X-Telegram-Bot-Api-Secret-Token', '')
            ->postJson($this->url(), $this->payload())
            ->assertForbidden();

        Queue::assertNothingPushed();
    }

    public function test_une_charge_utile_non_geree_est_acquittee_sans_traitement(): void
    {
        Queue::fake();

        $this->withHeader('X-Telegram-Bot-Api-Secret-Token', self::SECRET)
            ->postJson($this->url(), ['update_id' => 5, 'poll' => ['id' => 'x']])
            ->assertOk();

        // Acquitter évite que Telegram redélivre indéfiniment.
        Queue::assertNothingPushed();
    }

    public function test_le_webhook_n_exige_pas_de_jeton_csrf(): void
    {
        Queue::fake();

        // Une requête Telegram n'a ni session ni jeton CSRF : la route doit
        // vivre hors du groupe `web`.
        $this->withHeader('X-Telegram-Bot-Api-Secret-Token', self::SECRET)
            ->post($this->url(), $this->payload())
            ->assertOk();
    }
}
