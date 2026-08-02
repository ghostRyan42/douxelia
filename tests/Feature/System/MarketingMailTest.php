<?php

namespace Tests\Feature\System;

use App\Enums\Product_status;
use App\Http\Controllers\ProductController;
use App\Mail\NewArrivalsMail;
use App\Mail\PromotionsEmail;
use App\Models\Newsletter;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MarketingMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_nouveautes_sont_envoyees_aux_clients_et_aux_abonnes(): void
    {
        Mail::fake();

        $client = User::factory()->create(['isNewsLetter' => true, 'is_active' => true]);
        $abonne = Newsletter::factory()->create(['isVerified' => true]);
        Newsletter::factory()->create(['isVerified' => false]);

        Product::factory()->status(Product_status::NEW_ARRIVAL)->create();

        app(ProductController::class)->sendNewArrivalsEmail();

        Mail::assertSent(NewArrivalsMail::class, fn ($mail) => $mail->hasTo($client->email));
        Mail::assertSent(NewArrivalsMail::class, fn ($mail) => $mail->hasTo($abonne->email));
        Mail::assertSent(NewArrivalsMail::class, 2);
    }

    public function test_les_clients_desinscrits_ou_inactifs_sont_exclus(): void
    {
        Mail::fake();

        User::factory()->create(['isNewsLetter' => false]);
        User::factory()->inactive()->create(['isNewsLetter' => true]);

        Product::factory()->status(Product_status::NEW_ARRIVAL)->create();

        app(ProductController::class)->sendNewArrivalsEmail();

        Mail::assertNothingSent();
    }

    public function test_l_email_de_nouveautes_porte_un_lien_de_desinscription(): void
    {
        Mail::fake();

        $client = User::factory()->create(['newsletter_token' => 'jeton-client']);
        Product::factory()->status(Product_status::NEW_ARRIVAL)->create();

        app(ProductController::class)->sendNewArrivalsEmail();

        Mail::assertSent(NewArrivalsMail::class, function (NewArrivalsMail $mail) use ($client) {
            return $mail->hasTo($client->email)
                && str_contains($mail->data['unsubscribe_url'], 'jeton-client');
        });
    }

    public function test_les_promotions_sont_envoyees_avec_le_taux_de_reduction(): void
    {
        Mail::fake();

        $client = User::factory()->create();
        $promotion = Promotion::factory()->create(['reduction_percent' => 30]);
        Product::factory()->create(['promo_id' => $promotion->id]);

        app(ProductController::class)->sendPromotionsEmail($promotion->id);

        Mail::assertSent(PromotionsEmail::class, function (PromotionsEmail $mail) use ($client) {
            return $mail->hasTo($client->email) && str_contains((string) $mail->data['reduction'], '30');
        });
    }

    public function test_activer_une_promotion_declenche_la_campagne(): void
    {
        Mail::fake();

        User::factory()->create();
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
    }

    public function test_le_mail_de_verification_newsletter_a_un_sujet_explicite(): void
    {
        $newsletter = Newsletter::factory()->create();

        $envelope = (new \App\Mail\NewsletterVerificationMail($newsletter))->envelope();

        $this->assertSame('Confirmez votre inscription à la newsletter', $envelope->subject);
    }
}
