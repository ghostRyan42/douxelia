<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function adminRoutes(): array
    {
        return [
            'tableau de bord' => ['admin.dashboard'],
            'catégories' => ['categories.index'],
            'produits' => ['products.index'],
            'commandes' => ['orders.index'],
            'utilisateurs' => ['users.index'],
            'avis' => ['reviews.index'],
            'promotions' => ['promotions.index'],
            'messages' => ['messages.index'],
            'configurations' => ['configurations.index'],
            'filtres catalogue' => ['catalog-filters.index'],
            'mode d\'emploi' => ['admin.documentation'],
        ];
    }

    #[DataProvider('adminRoutes')]
    public function test_un_visiteur_est_redirige_vers_la_connexion_admin(string $route): void
    {
        $this->get(route($route))->assertRedirect(route('admin.login.form'));
    }

    #[DataProvider('adminRoutes')]
    public function test_un_client_ne_peut_pas_acceder_au_back_office(string $route): void
    {
        $this->actingAs($this->client())
            ->get(route($route))
            ->assertRedirect(route('admin.login.form'));
    }

    #[DataProvider('adminRoutes')]
    public function test_un_administrateur_accede_a_toutes_les_sections(string $route): void
    {
        $this->actingAs($this->admin())->get(route($route))->assertOk();
    }

    public function test_le_formulaire_de_connexion_admin_est_accessible(): void
    {
        $this->get(route('admin.login.form'))->assertOk();
    }

    public function test_un_administrateur_peut_se_connecter_au_back_office(): void
    {
        $admin = $this->admin(['password' => Hash::make('admin12345')]);

        $this->post(route('admin.login'), ['email' => $admin->email, 'password' => 'admin12345'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_un_client_ne_peut_pas_se_connecter_au_back_office(): void
    {
        $user = $this->client(['password' => Hash::make('client12345')]);

        $this->post(route('admin.login'), ['email' => $user->email, 'password' => 'client12345'])
            ->assertRedirect(route('admin.login.form'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_la_connexion_admin_valide_ses_champs(): void
    {
        $this->post(route('admin.login'), [])->assertSessionHasErrors(['email', 'password']);
    }
}
