<?php

namespace Tests\Feature\Admin;

use App\Models\CatalogFilter;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Le mode d'emploi du back-office.
 *
 * Il documente la boutique *et* affiche son état : une page qui se contenterait
 * de répondre 200 sans montrer les bons chiffres induirait en erreur.
 */
class AdminDocumentationTest extends TestCase
{
    use RefreshDatabase;

    private function page()
    {
        return $this->actingAs($this->admin())->get(route('admin.documentation'));
    }

    public function test_toutes_les_sections_sont_presentes(): void
    {
        $reponse = $this->page()->assertOk();

        foreach ([
            'apercu', 'articles', 'promotions', 'commandes', 'filtres',
            'tableau-de-bord', 'ia', 'bot', 'newsletter', 'boutique', 'acces',
        ] as $ancre) {
            $reponse->assertSee('id="'.$ancre.'"', false);
        }
    }

    public function test_les_statuts_reels_sont_documentes(): void
    {
        $reponse = $this->page();

        // Les libellés viennent des énumérations : renommer un statut sans
        // toucher à la documentation ne doit pas produire une page fausse.
        foreach (['Nouveau', 'Tendance', 'En vedette', 'Vente'] as $libelle) {
            $reponse->assertSee($libelle);
        }

        foreach (['En attente', 'Validée', 'Expédiée', 'Livrée', 'Annulée'] as $libelle) {
            $reponse->assertSee($libelle);
        }
    }

    public function test_la_page_affiche_l_etat_reel_de_la_boutique(): void
    {
        $category = Category::factory()->create();
        Product::factory()->count(3)->create(['category_id' => $category->id]);
        Product::factory()->inactive()->create(['category_id' => $category->id]);

        $this->page()
            ->assertSee('Articles en ligne')
            ->assertSee('4 au total');
    }

    public function test_les_filtres_reellement_actifs_sont_listes(): void
    {
        CatalogFilter::factory()->create(['key' => 'couleur', 'label' => 'Nuance', 'is_active' => true]);
        CatalogFilter::factory()->create(['key' => 'taille', 'label' => 'Coupe', 'is_active' => false]);

        $reponse = $this->page();

        $reponse->assertSee('Nuance');
        $reponse->assertDontSee('Coupe');
    }

    public function test_les_promotions_en_cours_sont_distinguees_des_promotions_programmees(): void
    {
        Promotion::factory()->create([
            'is_active' => true,
            'date_start' => now()->subDay(),
            'date_end' => now()->addWeek(),
        ]);

        Promotion::factory()->create([
            'is_active' => true,
            'date_start' => now()->addWeek(),
            'date_end' => now()->addMonth(),
        ]);

        $this->page()->assertSee('1 promotion(s) sont programmée(s) pour plus tard.');
    }

    public function test_l_etat_des_integrations_facultatives_est_annonce(): void
    {
        config(['services.openrouter.key' => null, 'commerce-bot.telegram.token' => null]);

        $this->page()
            ->assertSee('Rédaction assistée : non configurée')
            ->assertSee('Bot non configuré');
    }

    public function test_un_client_n_accede_pas_au_mode_d_emploi(): void
    {
        $this->actingAs($this->client())
            ->get(route('admin.documentation'))
            ->assertRedirect(route('admin.login.form'));
    }
}
