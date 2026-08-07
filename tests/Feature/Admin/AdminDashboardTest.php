<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): static
    {
        return $this->actingAs($this->admin());
    }

    public function test_le_tableau_de_bord_repond_sur_une_boutique_vide(): void
    {
        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('summary', fn (array $summary) => $summary['revenue'] === 0.0);
    }

    public function test_la_periode_par_defaut_couvre_trente_jours(): void
    {
        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('days', 30)
            ->assertViewHas('summary', fn (array $s) => $s['period']['days'] === 30);
    }

    public function test_la_periode_est_selectionnable(): void
    {
        $this->actingAsAdmin()
            ->get(route('admin.dashboard', ['days' => 7]))
            ->assertOk()
            ->assertViewHas('days', 7)
            ->assertViewHas('dailyRevenue', fn (array $series) => count($series) === 7);
    }

    public function test_une_periode_hors_liste_retombe_sur_le_defaut(): void
    {
        $this->actingAsAdmin()
            ->get(route('admin.dashboard', ['days' => 9999]))
            ->assertOk()
            ->assertViewHas('days', 30);
    }

    public function test_le_chiffre_d_affaires_exclut_les_commandes_annulees(): void
    {
        Order::factory()->create(['total_price' => 40000, 'created_at' => now()->subDay()]);
        Order::factory()->status(OrderStatus::CANCELED)->create([
            'total_price' => 99000, 'created_at' => now()->subDay(),
        ]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('summary', fn (array $s) => $s['revenue'] === 40000.0 && $s['orders'] === 1);
    }

    public function test_les_articles_a_reapprovisionner_sont_listes(): void
    {
        Product::factory()->create(['name' => 'Presque épuisé', 'stock' => 1]);
        Product::factory()->create(['name' => 'Bien fourni', 'stock' => 50]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Presque épuisé')
            // L'article bien approvisionné figure ailleurs sur la page (il
            // stagne), d'où l'assertion sur la liste plutôt que sur le HTML.
            ->assertViewHas('lowStock', fn (array $rows) => collect($rows)->pluck('name')->all() === ['Presque épuisé']);
    }

    public function test_les_articles_qui_stagnent_sont_listes(): void
    {
        Product::factory()->create(['name' => 'Jamais vendu', 'stock' => 4]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Jamais vendu')
            ->assertSee('jamais vendu');
    }

    public function test_les_articles_mal_notes_sont_listes(): void
    {
        $produit = Product::factory()->create(['name' => 'Décevant', 'stock' => 30]);
        Review::factory()->count(2)->create(['product_id' => $produit->id, 'rating' => 1]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Décevant');
    }

    public function test_les_paniers_abandonnes_sont_comptes(): void
    {
        Cart::factory()->create(['user_id' => User::factory()->create()->id, 'updated_at' => now()->subHour()]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('summary', fn (array $s) => $s['abandoned_carts'] === 1);
    }

    public function test_les_meilleures_ventes_alimentent_le_graphe(): void
    {
        $produit = Product::factory()->create(['name' => 'Robe Émeraude']);
        $order = Order::factory()->create(['created_at' => now()->subDay()]);
        OrderItem::factory()->create([
            'order_id' => $order->id, 'product_id' => $produit->id, 'quantity' => 3, 'price' => 90000,
        ]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('topProducts', fn (array $top) => $top[0]['name'] === 'Robe Émeraude' && $top[0]['quantity'] === 3);
    }

    public function test_la_repartition_par_categorie_est_transmise(): void
    {
        $category = Category::factory()->create(['name' => 'Robes']);
        $order = Order::factory()->create(['created_at' => now()->subDay()]);
        OrderItem::factory()->create([
            'order_id' => $order->id, 'price' => 50000,
            'product_id' => Product::factory()->create(['category_id' => $category->id])->id,
        ]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('revenueByCategory', fn (array $rows) => $rows[0]['category'] === 'Robes' && $rows[0]['share'] === 100.0);
    }

    public function test_l_entonnoir_couvre_tous_les_statuts(): void
    {
        Order::factory()->create(['created_at' => now()->subDay()]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('orderFunnel', fn (array $funnel) => count($funnel) === count(OrderStatus::cases()));
    }

    public function test_l_evolution_est_calculee_par_rapport_a_la_periode_precedente(): void
    {
        Order::factory()->create(['total_price' => 10000, 'created_at' => now()->subDays(40)]);
        Order::factory()->create(['total_price' => 20000, 'created_at' => now()->subDay()]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('summary', fn (array $s) => $s['revenue_change'] === 100.0);
    }

    public function test_les_dernieres_commandes_sont_affichees(): void
    {
        $client = User::factory()->create(['name' => 'Awa', 'last_name' => 'Koné']);
        Order::factory()->create(['user_id' => $client->id, 'created_at' => now()->subHour()]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Awa Koné');
    }

    // --- API conservées ------------------------------------------------------

    public function test_les_donnees_journalieres_restent_exposees_en_json(): void
    {
        // Deux appels séparés à now() : un mois en cours à cheval sur son
        // dernier jour verrait la requête et l'attente diverger.
        $this->freezeTime();

        Order::factory()->create(['total_price' => 15000]);

        $response = $this->actingAsAdmin()
            ->getJson(route('admin.dashboard.daily-data', (int) now()->format('n')))
            ->assertOk();

        $this->assertSame(now()->daysInMonth, count($response->json()));
    }

    public function test_un_mois_invalide_est_refuse(): void
    {
        $this->actingAsAdmin()->get('/admin/dashboard/daily-data/13')->assertNotFound();
    }

    public function test_les_statistiques_temps_reel_restent_exposees(): void
    {
        Order::factory()->create(['total_price' => 5000]);

        $this->actingAsAdmin()
            ->getJson(route('admin.dashboard.realtime-stats'))
            ->assertOk()
            ->assertJsonStructure(['today_users', 'today_orders', 'today_revenue', 'online_users'])
            ->assertJsonPath('today_orders', 1);
    }
}
