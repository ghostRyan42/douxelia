<?php

namespace Tests\Feature\System;

use App\Enums\Product_status;
use App\Jobs\SendCampaignEmail;
use App\Mail\NewArrivalsMail;
use App\Mail\PromotionsEmail;
use App\Models\Newsletter;
use App\Models\NewsletterCampaign;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Services\NewsletterAudience;
use App\Services\NewsletterCampaignService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use RuntimeException;
use Tests\TestCase;

class NewsletterCampaignTest extends TestCase
{
    use RefreshDatabase;

    private function service(): NewsletterCampaignService
    {
        return app(NewsletterCampaignService::class);
    }

    private function newArrival(): Product
    {
        return Product::factory()->status(Product_status::NEW_ARRIVAL)->create();
    }

    // --- audience -----------------------------------------------------------

    public function test_l_audience_reunit_clients_abonnes_et_inscrits_verifies(): void
    {
        User::factory()->create(['isNewsLetter' => true]);
        Newsletter::factory()->create(['isVerified' => true]);

        $this->assertSame(2, app(NewsletterAudience::class)->count());
    }

    public function test_l_audience_exclut_les_desinscrits_inactifs_et_administrateurs(): void
    {
        User::factory()->create(['isNewsLetter' => false]);
        User::factory()->inactive()->create(['isNewsLetter' => true]);
        User::factory()->admin()->create(['isNewsLetter' => true]);
        Newsletter::factory()->create(['isVerified' => false]);

        $this->assertSame(0, app(NewsletterAudience::class)->count());
    }

    public function test_une_adresse_inscrite_des_deux_cotes_n_est_comptee_qu_une_fois(): void
    {
        User::factory()->create(['email' => 'awa@example.test', 'isNewsLetter' => true]);
        Newsletter::factory()->create(['email' => 'awa@example.test', 'isVerified' => true]);

        $this->assertSame(1, app(NewsletterAudience::class)->count());
    }

    public function test_un_jeton_de_desinscription_est_genere_s_il_manque(): void
    {
        $user = User::factory()->create(['isNewsLetter' => true, 'newsletter_token' => null]);

        $recipient = app(NewsletterAudience::class)->recipients()->first();

        // Sans jeton, le lien de désinscription pointait dans le vide.
        $this->assertNotEmpty($recipient['token']);
        $this->assertSame($recipient['token'], $user->fresh()->newsletter_token);
    }

    // --- mise en file progressive -------------------------------------------

    public function test_une_campagne_est_mise_en_file_avec_un_job_par_destinataire(): void
    {
        Queue::fake();
        User::factory()->count(3)->create(['isNewsLetter' => true]);
        $this->newArrival();

        $campaign = $this->service()->queueNewArrivals();

        $this->assertSame(3, $campaign->recipients_total);
        $this->assertSame(NewsletterCampaign::STATUS_QUEUED, $campaign->status);

        Queue::assertPushed(SendCampaignEmail::class, 3);
    }

    public function test_les_envois_sont_etales_selon_la_cadence_configuree(): void
    {
        // Le calcul du décalage et sa vérification appellent tous deux now() :
        // sans horloge figée, une exécution un peu lente sous CI chargée peut
        // glisser d'une fraction de seconde et faire arrondir le premier envoi
        // à -1 au lieu de 0. Geler le temps rend le calcul exact.
        $this->freezeTime();

        Queue::fake();
        config(['newsletter.rate_per_minute' => 20]); // un envoi toutes les 3 s
        User::factory()->count(3)->create(['isNewsLetter' => true]);
        $this->newArrival();

        $this->service()->queueNewArrivals();

        $delays = [];
        Queue::assertPushed(SendCampaignEmail::class, function (SendCampaignEmail $job) use (&$delays) {
            $delays[] = (int) round(now()->diffInSeconds($job->delay ?? now(), false));

            return true;
        });

        sort($delays);

        // Le premier part tout de suite, les suivants toutes les 3 secondes.
        $this->assertSame([0, 3, 6], $delays);
    }

    public function test_une_cadence_plus_lente_etale_davantage(): void
    {
        $this->freezeTime();

        Queue::fake();
        config(['newsletter.rate_per_minute' => 2]); // un envoi toutes les 30 s
        User::factory()->count(2)->create(['isNewsLetter' => true]);
        $this->newArrival();

        $this->service()->queueNewArrivals();

        $maxDelay = 0;
        Queue::assertPushed(SendCampaignEmail::class, function (SendCampaignEmail $job) use (&$maxDelay) {
            $maxDelay = max($maxDelay, (int) round(now()->diffInSeconds($job->delay ?? now(), false)));

            return true;
        });

        $this->assertSame(30, $maxDelay);
    }

    public function test_une_campagne_sans_destinataire_est_refusee(): void
    {
        Queue::fake();
        $this->newArrival();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Aucun destinataire');

        $this->service()->queueNewArrivals();
    }

    public function test_une_campagne_nouveautes_sans_nouveaute_est_refusee(): void
    {
        Queue::fake();
        User::factory()->create(['isNewsLetter' => true]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Aucune nouveauté');

        $this->service()->queueNewArrivals();
    }

    public function test_la_meme_demande_ne_part_pas_deux_fois(): void
    {
        Queue::fake();
        User::factory()->count(2)->create(['isNewsLetter' => true]);
        $this->newArrival();

        $first = $this->service()->queueNewArrivals(idempotencyKey: 'tg-42');
        $second = $this->service()->queueNewArrivals(idempotencyKey: 'tg-42');

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, NewsletterCampaign::count());
        Queue::assertPushed(SendCampaignEmail::class, 2);
    }

    // --- exécution ----------------------------------------------------------

    public function test_les_emails_partent_reellement_quand_la_file_tourne(): void
    {
        Mail::fake();
        $client = User::factory()->create(['isNewsLetter' => true]);
        $this->newArrival();

        $this->service()->queueNewArrivals();

        Mail::assertSent(NewArrivalsMail::class, fn ($mail) => $mail->hasTo($client->email));
    }

    public function test_la_campagne_suit_sa_progression_jusqu_a_l_achevement(): void
    {
        Mail::fake();
        User::factory()->count(2)->create(['isNewsLetter' => true]);
        $this->newArrival();

        $campaign = $this->service()->queueNewArrivals()->fresh();

        $this->assertSame(NewsletterCampaign::STATUS_SENT, $campaign->status);
        $this->assertSame(2, $campaign->sent_count);
        $this->assertSame(100, $campaign->progressPercent());
        $this->assertNotNull($campaign->finished_at);
    }

    public function test_chaque_email_porte_un_lien_de_desinscription(): void
    {
        Mail::fake();
        $client = User::factory()->create(['isNewsLetter' => true, 'newsletter_token' => 'jeton-client']);
        $this->newArrival();

        $this->service()->queueNewArrivals();

        Mail::assertSent(NewArrivalsMail::class, fn (NewArrivalsMail $mail) => $mail->hasTo($client->email)
            && str_contains($mail->data['unsubscribe_url'], 'jeton-client'));
    }

    // --- promotions ---------------------------------------------------------

    public function test_une_campagne_de_promotion_annonce_le_taux_de_reduction(): void
    {
        Mail::fake();
        $client = User::factory()->create(['isNewsLetter' => true]);

        $promotion = Promotion::factory()->create(['reduction_percent' => 30]);
        Product::factory()->create(['promo_id' => $promotion->id]);

        $campaign = $this->service()->queuePromotion($promotion->id);

        $this->assertStringContainsString('30', $campaign->subject);
        Mail::assertSent(PromotionsEmail::class, fn (PromotionsEmail $mail) => $mail->hasTo($client->email)
            && str_contains((string) $mail->data['reduction'], '30'));
    }

    public function test_une_promotion_sans_article_est_refusee(): void
    {
        Queue::fake();
        User::factory()->create(['isNewsLetter' => true]);
        $promotion = Promotion::factory()->create();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('aucun article');

        $this->service()->queuePromotion($promotion->id);
    }

    public function test_une_promotion_inconnue_est_refusee(): void
    {
        Queue::fake();
        User::factory()->create(['isNewsLetter' => true]);

        $this->expectException(RuntimeException::class);

        $this->service()->queuePromotion(9999);
    }

    // --- intégration avec le back-office ------------------------------------

    public function test_activer_une_promotion_declenche_la_campagne(): void
    {
        Mail::fake();
        User::factory()->create(['isNewsLetter' => true]);

        $promotion = Promotion::factory()->create(['reduction_percent' => 20]);
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('promotions.update', $promotion->id), [
                'libelle' => 'Soldes',
                'reduction_percent' => 20,
                'date_start' => now()->toDateString(),
                'date_end' => now()->addWeek()->toDateString(),
                'is_active' => '1',
                'products_to_add' => json_encode([$product->id]),
            ])
            ->assertRedirect(route('promotions.index'));

        Mail::assertSent(PromotionsEmail::class);
        $this->assertSame(1, NewsletterCampaign::count());
    }

    public function test_une_campagne_impossible_ne_fait_pas_echouer_la_promotion(): void
    {
        Mail::fake();
        // Aucun destinataire : la campagne ne peut pas partir.
        $promotion = Promotion::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('promotions.update', $promotion->id), [
                'libelle' => 'Soldes',
                'reduction_percent' => 20,
                'date_start' => now()->toDateString(),
                'date_end' => now()->addWeek()->toDateString(),
                'is_active' => '1',
                'products_to_add' => json_encode([$product->id]),
            ])
            ->assertRedirect(route('promotions.index'))
            ->assertSessionHas('success')
            ->assertSessionHas('warning');

        $this->assertSame('Soldes', $promotion->fresh()->libelle);
        Mail::assertNothingSent();
    }

    public function test_le_mail_de_verification_newsletter_a_un_sujet_explicite(): void
    {
        $newsletter = Newsletter::factory()->create();

        $this->assertSame(
            'Confirmez votre inscription à la newsletter',
            (new \App\Mail\NewsletterVerificationMail($newsletter))->envelope()->subject,
        );
    }
}
