<?php

namespace Tests\Feature\CommerceBot;

use App\Enums\Product_status;
use App\Jobs\SendCampaignEmail;
use App\Models\NewsletterCampaign;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Telegram\Update;
use Douxelia\CommerceBot\Tests\Support\SpyTelegram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * Le bot, les adaptateurs Douxelia et la file d'attente réelle.
 */
class CampaignFromTelegramTest extends TestCase
{
    use RefreshDatabase;

    private SpyTelegram $telegram;
    private Bot $bot;
    private int $updateId = 0;

    protected function setUp(): void
    {
        parent::setUp();

        config(['commerce-bot.admins' => [42 => 'Awa']]);

        $this->telegram = new SpyTelegram();
        $this->app->instance(TelegramGateway::class, $this->telegram);
        $this->bot = $this->app->make(Bot::class);
    }

    private function text(string $text): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'message' => ['chat' => ['id' => 7], 'from' => ['id' => 42], 'text' => $text],
        ]);
    }

    private function button(string $data): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'callback_query' => [
                'id' => 'cb-'.$this->updateId,
                'from' => ['id' => 42],
                'data' => $data,
                'message' => ['chat' => ['id' => 7]],
            ],
        ]);
    }

    // --- campagne -----------------------------------------------------------

    public function test_la_taille_reelle_de_l_audience_est_annoncee(): void
    {
        User::factory()->count(3)->create(['isNewsLetter' => true]);

        $this->bot->handle($this->text('/campagne'));

        $this->assertTrue($this->telegram->saidSomethingContaining('3 abonné(s)'));
    }

    public function test_valider_remplit_la_file_avec_un_job_par_abonne(): void
    {
        Queue::fake();
        User::factory()->count(4)->create(['isNewsLetter' => true]);
        Product::factory()->status(Product_status::NEW_ARRIVAL)->create();

        $this->bot->handle($this->text('/campagne'));
        $this->bot->handle($this->button('campaign:send'));

        Queue::assertPushed(SendCampaignEmail::class, 4);

        $campaign = NewsletterCampaign::firstOrFail();

        $this->assertSame(4, $campaign->recipients_total);
        $this->assertSame('Awa', $campaign->requested_by);
    }

    public function test_rien_n_est_mis_en_file_avant_validation(): void
    {
        Queue::fake();
        User::factory()->create(['isNewsLetter' => true]);
        Product::factory()->status(Product_status::NEW_ARRIVAL)->create();

        $this->bot->handle($this->text('/campagne'));

        Queue::assertNothingPushed();
        $this->assertSame(0, NewsletterCampaign::count());
    }

    public function test_annuler_ne_lance_aucune_campagne(): void
    {
        Queue::fake();
        User::factory()->create(['isNewsLetter' => true]);
        Product::factory()->status(Product_status::NEW_ARRIVAL)->create();

        $this->bot->handle($this->text('/campagne'));
        $this->bot->handle($this->button('campaign:cancel'));

        Queue::assertNothingPushed();
        $this->assertSame(0, NewsletterCampaign::count());
    }

    public function test_l_absence_de_nouveaute_est_expliquee_plutot_que_silencieuse(): void
    {
        Queue::fake();
        User::factory()->create(['isNewsLetter' => true]);
        // Aucun produit en « nouveauté ».

        $this->bot->handle($this->text('/campagne'));
        $this->bot->handle($this->button('campaign:send'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Aucune nouveauté'));
        $this->assertSame(0, NewsletterCampaign::count());
    }

    public function test_un_double_appui_ne_lance_qu_une_campagne(): void
    {
        Queue::fake();
        User::factory()->count(2)->create(['isNewsLetter' => true]);
        Product::factory()->status(Product_status::NEW_ARRIVAL)->create();

        $this->bot->handle($this->text('/campagne'));

        $confirmation = $this->button('campaign:send');
        $this->bot->handle($confirmation);
        $this->bot->handle($confirmation);

        $this->assertSame(1, NewsletterCampaign::count());
        Queue::assertPushed(SendCampaignEmail::class, 2);
    }

    // --- suggestions --------------------------------------------------------

    public function test_les_suggestions_reposent_sur_le_catalogue_reel(): void
    {
        Product::factory()->create(['name' => 'Sac oublié', 'stock' => 8]);

        $this->bot->handle($this->text('/suggestions'));

        $this->assertTrue($this->telegram->saidSomethingContaining('Sac oublié'));
        $this->assertTrue($this->telegram->saidSomethingContaining('Déstocker'));
    }

    public function test_valider_une_suggestion_cree_une_promotion_appliquee_aux_articles(): void
    {
        $dormant = Product::factory()->create(['name' => 'Sac oublié', 'stock' => 8, 'price' => 20000]);

        $this->bot->handle($this->text('/suggestions'));
        $this->bot->handle($this->button('suggestion:apply'));

        $promotion = Promotion::firstOrFail();

        $this->assertTrue($promotion->is_active);
        $this->assertGreaterThanOrEqual(10, $promotion->reduction_percent);

        $dormant->refresh();

        $this->assertSame($promotion->id, $dormant->promo_id);
        // La remise se voit immédiatement dans la boutique.
        $this->assertLessThan(20000, $dormant->reduce_price);
    }

    public function test_ecarter_une_suggestion_ne_cree_aucune_promotion(): void
    {
        Product::factory()->create(['name' => 'Sac oublié', 'stock' => 8]);

        $this->bot->handle($this->text('/suggestions'));
        $this->bot->handle($this->button('suggestion:dismiss'));

        $this->assertSame(0, Promotion::count());
    }

    public function test_un_catalogue_sain_ne_produit_pas_de_proposition_de_remise(): void
    {
        // Tout est vendu récemment : rien ne dort.
        $this->bot->handle($this->text('/suggestions'));

        $this->assertSame(0, Promotion::count());
    }

    public function test_les_commandes_restent_reservees_aux_administrateurs(): void
    {
        Queue::fake();
        User::factory()->create(['isNewsLetter' => true]);

        foreach (['/campagne', '/suggestions'] as $command) {
            $this->bot->handle(Update::fromPayload([
                'update_id' => ++$this->updateId,
                'message' => ['chat' => ['id' => 7], 'from' => ['id' => 111], 'text' => $command],
            ]));
        }

        Queue::assertNothingPushed();
        $this->assertSame(0, Promotion::count());
    }
}
