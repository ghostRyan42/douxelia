<?php

namespace Tests\Feature\System;

use App\Mail\NewsletterVerificationMail;
use App\Models\Newsletter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_s_inscrit_et_recoit_un_email_de_confirmation(): void
    {
        Mail::fake();

        $this->post(route('newsletter.subscribe'), ['email' => 'awa@example.test'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('newsletters', ['email' => 'awa@example.test', 'isVerified' => false]);

        Mail::assertSent(NewsletterVerificationMail::class, fn ($mail) => $mail->hasTo('awa@example.test'));
    }

    public function test_un_jeton_de_verification_est_genere_a_l_inscription(): void
    {
        Mail::fake();

        $this->post(route('newsletter.subscribe'), ['email' => 'awa@example.test']);

        $this->assertNotEmpty(Newsletter::first()->verification_token);
    }

    public function test_l_adresse_email_est_validee(): void
    {
        Mail::fake();

        $this->post(route('newsletter.subscribe'), ['email' => 'pas-un-email'])
            ->assertSessionHasErrors('email');

        Mail::assertNothingSent();
    }

    public function test_une_adresse_deja_inscrite_est_refusee(): void
    {
        Mail::fake();
        Newsletter::factory()->create(['email' => 'awa@example.test']);

        $this->post(route('newsletter.subscribe'), ['email' => 'awa@example.test'])
            ->assertSessionHasErrors('email');
    }

    public function test_le_lien_de_confirmation_valide_l_inscription(): void
    {
        $newsletter = Newsletter::factory()->create();

        $this->getJson('/newsletter/verify/'.$newsletter->verification_token)
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertTrue($newsletter->fresh()->isVerified);
    }

    public function test_un_lien_de_confirmation_invalide_renvoie_404(): void
    {
        $this->getJson('/newsletter/verify/jeton-inconnu')
            ->assertStatus(404)
            ->assertJson(['success' => false]);
    }

    public function test_le_lien_de_desinscription_retire_l_adresse(): void
    {
        $newsletter = Newsletter::factory()->create();

        $this->getJson(route('newsletter.unsubscribe', $newsletter->verification_token))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('newsletters', ['id' => $newsletter->id]);
    }

    public function test_un_client_connecte_s_inscrit_via_son_compte(): void
    {
        Mail::fake();
        $user = $this->client(['isNewsLetter' => false]);

        $this->actingAs($user)
            ->post(route('newsletter.subscribe'))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue((bool) $user->fresh()->isNewsLetter);
        Mail::assertNothingSent();
    }

    public function test_un_client_connecte_peut_se_desinscrire(): void
    {
        $user = $this->client(['isNewsLetter' => true]);

        $this->actingAs($user)
            ->post(route('newsletter.unsubscribe.user'))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFalse((bool) $user->fresh()->isNewsLetter);
    }
}
