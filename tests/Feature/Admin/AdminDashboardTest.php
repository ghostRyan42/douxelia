<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Order;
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

    public function test_le_tableau_de_bord_agrege_les_compteurs_du_mois(): void
    {
        Category::factory()->count(2)->create();
        Product::factory()->count(3)->create();
        User::factory()->count(4)->create();
        Review::factory()->count(2)->create();
        Order::factory()->count(2)->create(['total_price' => 10000]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalDeals', 2)
            ->assertViewHas('totalRevenue', 20000);
    }

    public function test_le_tableau_de_bord_ignore_les_donnees_des_autres_mois(): void
    {
        Order::factory()->create(['created_at' => now()->subYear()]);

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalDeals', 0);
    }

    public function test_le_graphique_couvre_les_douze_mois(): void
    {
        Order::factory()->create();

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('chartData', function ($chartData) {
                return count($chartData) === 12
                    && array_key_exists('inscriptions', $chartData[0])
                    && array_key_exists('commandes', $chartData[0])
                    && array_key_exists('revenue', $chartData[0]);
            });
    }

    public function test_le_graphique_compte_les_commandes_du_mois_courant(): void
    {
        Order::factory()->count(3)->create();
        $mois = (int) now()->format('n');

        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertViewHas('chartData', fn ($chartData) => $chartData[$mois - 1]['commandes'] === 3);
    }

    public function test_les_donnees_journalieres_sont_exposees_en_json(): void
    {
        Order::factory()->create(['total_price' => 15000]);
        $mois = (int) now()->format('n');
        $jour = (int) now()->format('j');

        $response = $this->actingAsAdmin()
            ->getJson(route('admin.dashboard.daily-data', $mois))
            ->assertOk();

        $data = $response->json();

        $this->assertSame(now()->daysInMonth, count($data));
        $this->assertSame(1, $data[$jour - 1]['commandes']);
        $this->assertEquals(15000, $data[$jour - 1]['revenue']);
    }

    public function test_un_mois_invalide_est_refuse(): void
    {
        $this->actingAsAdmin()->get('/admin/dashboard/daily-data/13')->assertNotFound();
    }

    public function test_les_statistiques_temps_reel_sont_exposees(): void
    {
        Order::factory()->create(['total_price' => 5000]);
        User::factory()->create();

        $this->actingAsAdmin()
            ->getJson(route('admin.dashboard.realtime-stats'))
            ->assertOk()
            ->assertJsonStructure(['today_users', 'today_orders', 'today_revenue', 'online_users'])
            ->assertJsonPath('today_orders', 1);
    }
}
