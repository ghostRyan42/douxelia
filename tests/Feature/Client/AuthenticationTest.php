<?php

namespace Tests\Feature\Client;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_ecrans_d_authentification_sont_rendus_par_inertia(): void
    {
        $this->get('/login')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Login'));

        $this->get('/register')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Register'));

        $this->get('/forgot-password')->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Auth/ForgotPassword'));

        $this->get('/reset-password/jeton-de-test')->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Auth/ResetPassword')
                ->where('token', 'jeton-de-test')
            );
    }

    public function test_un_utilisateur_peut_se_connecter(): void
    {
        $user = User::factory()->create(['password' => Hash::make('motdepasse123')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'motdepasse123'])
            ->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_un_mauvais_mot_de_passe_est_refuse(): void
    {
        $user = User::factory()->create(['password' => Hash::make('motdepasse123')]);

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'incorrect'])
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_un_visiteur_peut_creer_un_compte(): void
    {
        $this->post('/register', [
            'name' => 'Awa',
            'last_name' => 'Koné',
            'email' => 'awa@example.test',
            'password' => 'motdepasse123',
            'password_confirmation' => 'motdepasse123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'awa@example.test']);
        $this->assertAuthenticated();
    }

    public function test_l_inscription_valide_les_champs_obligatoires(): void
    {
        $this->post('/register', [])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_un_utilisateur_peut_se_deconnecter(): void
    {
        $this->actingAs($this->client())->post('/logout');

        $this->assertGuest();
    }

    public function test_la_page_de_verification_d_email_est_reservee_aux_connectes(): void
    {
        $this->get(route('verification.notice'))->assertRedirect('/login');

        $this->actingAs($this->client())
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Auth/VerifyEmail'));
    }

    public function test_un_email_de_verification_peut_etre_renvoye(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect();

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_un_lien_de_reinitialisation_est_envoye(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_le_mot_de_passe_peut_etre_reinitialise(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'nouveaumotdepasse',
                'password_confirmation' => 'nouveaumotdepasse',
            ])->assertSessionHasNoErrors();

            return true;
        });

        $this->assertTrue(Hash::check('nouveaumotdepasse', $user->fresh()->password));
    }

    public function test_les_pages_client_exigent_une_authentification(): void
    {
        foreach ([
            route('cart.index'),
            route('wishlist.index'),
            route('order.client'),
            route('order.liste'),
        ] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }
}
