<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Newsletter;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\CommerceMetrics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommerceMetricsTest extends TestCase
{
    use RefreshDatabase;

    private function metrics(int $days = 30): CommerceMetrics
    {
        return CommerceMetrics::lastDays($days);
    }

    private function order(array $attributes = [], ?\Closure $withItems = null): Order
    {
        $order = Order::factory()->create($attributes + ['created_at' => now()->subDay()]);

        if ($withItems !== null) {
            $withItems($order);
        }

        return $order;
    }

    // --- chiffre d'affaires -------------------------------------------------

    public function test_le_chiffre_d_affaires_somme_les_commandes_honorees(): void
    {
        $this->order(['total_price' => 30000]);
        $this->order(['total_price' => 20000, 'status' => OrderStatus::DELIVERED->value]);

        $this->assertSame(50000.0, $this->metrics()->revenue());
    }

    public function test_une_commande_annulee_ne_compte_pas_dans_le_chiffre_d_affaires(): void
    {
        $this->order(['total_price' => 30000]);
        $this->order(['total_price' => 99000, 'status' => OrderStatus::CANCELED->value]);

        $this->assertSame(30000.0, $this->metrics()->revenue());
        $this->assertSame(1, $this->metrics()->orderCount());
    }

    public function test_une_commande_hors_periode_est_exclue(): void
    {
        $this->order(['total_price' => 30000]);
        Order::factory()->create(['total_price' => 50000, 'created_at' => now()->subDays(90)]);

        $this->assertSame(30000.0, $this->metrics(30)->revenue());
    }

    public function test_le_panier_moyen_rapporte_le_chiffre_au_nombre_de_commandes(): void
    {
        $this->order(['total_price' => 30000]);
        $this->order(['total_price' => 20000]);

        $this->assertSame(25000.0, $this->metrics()->averageOrderValue());
    }

    public function test_le_panier_moyen_vaut_zero_sans_commande(): void
    {
        $this->assertSame(0.0, $this->metrics()->averageOrderValue());
    }

    // --- comparaison de période --------------------------------------------

    public function test_la_periode_precedente_a_la_meme_duree_et_precede_immediatement(): void
    {
        $metrics = CommerceMetrics::lastDays(7);
        $previous = $metrics->previousPeriod();

        $this->assertSame(7, $previous->lengthInDays());
        $this->assertTrue($previous->to()->lessThan($metrics->from()));
    }

    public function test_l_evolution_compare_a_la_periode_precedente(): void
    {
        // 20 000 il y a 40 jours, 30 000 dans les 30 derniers jours : +50 %.
        Order::factory()->create(['total_price' => 20000, 'created_at' => now()->subDays(40)]);
        $this->order(['total_price' => 30000]);

        $this->assertSame(50.0, $this->metrics(30)->changeIn('revenue'));
    }

    public function test_l_evolution_est_indeterminee_quand_la_base_est_nulle(): void
    {
        $this->order(['total_price' => 30000]);

        // Rien avant : annoncer « +∞ % » n'aurait aucun sens.
        $this->assertNull($this->metrics(30)->changeIn('revenue'));
    }

    public function test_l_evolution_est_nulle_quand_rien_ne_se_passe(): void
    {
        $this->assertSame(0.0, $this->metrics(30)->changeIn('revenue'));
    }

    // --- indicateurs de santé ----------------------------------------------

    public function test_le_taux_d_annulation_est_exprime_en_pourcentage(): void
    {
        $this->order();
        $this->order();
        $this->order(['status' => OrderStatus::CANCELED->value]);
        $this->order(['status' => OrderStatus::CANCELED->value]);

        $this->assertSame(50.0, $this->metrics()->cancellationRate());
    }

    public function test_le_taux_de_clients_recurrents_compte_ceux_qui_reviennent(): void
    {
        $fidele = User::factory()->create();
        $this->order(['user_id' => $fidele->id]);
        $this->order(['user_id' => $fidele->id]);
        $this->order(['user_id' => User::factory()->create()->id]);

        $this->assertSame(50.0, $this->metrics()->repeatCustomerRate());
    }

    public function test_un_panier_rempli_sans_commande_ulterieure_est_abandonne(): void
    {
        $indecis = User::factory()->create();
        Cart::factory()->create(['user_id' => $indecis->id, 'updated_at' => now()->subHours(3)]);

        $acheteur = User::factory()->create();
        Cart::factory()->create(['user_id' => $acheteur->id, 'updated_at' => now()->subHours(5)]);
        Order::factory()->create(['user_id' => $acheteur->id, 'created_at' => now()->subHours(2)]);

        $this->assertSame(1, $this->metrics()->abandonedCarts());
    }

    public function test_le_nombre_d_abonnes_cumule_les_deux_sources(): void
    {
        Newsletter::factory()->count(2)->create(['isVerified' => true]);
        Newsletter::factory()->create(['isVerified' => false]);
        User::factory()->count(3)->create(['isNewsLetter' => true]);
        User::factory()->create(['isNewsLetter' => false]);
        User::factory()->admin()->create(['isNewsLetter' => true]);

        $this->assertSame(5, $this->metrics()->newsletterSubscribers());
    }

    // --- séries -------------------------------------------------------------

    public function test_la_serie_journaliere_couvre_toute_la_periode_sans_trou(): void
    {
        $series = $this->metrics(7)->dailyRevenue();

        $this->assertCount(7, $series);
        $this->assertSame(0.0, $series[0]['revenue']);
    }

    public function test_la_serie_journaliere_place_le_chiffre_au_bon_jour(): void
    {
        // now() est appelé à la fois pour écrire la commande et pour relire le
        // bon jour : sans horloge figée, un test qui chevauche minuit entre les
        // deux appels viserait deux jours différents.
        $this->freezeTime();

        Order::factory()->create(['total_price' => 15000, 'created_at' => now()->subDays(2)->setTime(10, 0)]);

        $series = collect($this->metrics(7)->dailyRevenue())->keyBy('date');

        $this->assertSame(15000.0, $series[now()->subDays(2)->toDateString()]['revenue']);
        $this->assertSame(1, $series[now()->subDays(2)->toDateString()]['orders']);
    }

    public function test_les_meilleurs_produits_sont_classes_par_chiffre_d_affaires(): void
    {
        $vedette = Product::factory()->create(['name' => 'Robe Émeraude']);
        $discret = Product::factory()->create(['name' => 'Sac cabas']);

        $order = $this->order();
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $vedette->id, 'quantity' => 2, 'price' => 60000]);
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $discret->id, 'quantity' => 1, 'price' => 10000]);

        $top = $this->metrics()->topProducts();

        $this->assertSame('Robe Émeraude', $top[0]['name']);
        $this->assertSame(2, $top[0]['quantity']);
        $this->assertSame(60000.0, $top[0]['revenue']);
    }

    public function test_la_repartition_par_categorie_totalise_cent_pour_cent(): void
    {
        $robes = Category::factory()->create(['name' => 'Robes']);
        $sacs = Category::factory()->create(['name' => 'Sacs']);

        $order = $this->order();
        OrderItem::factory()->create([
            'order_id' => $order->id, 'price' => 75000,
            'product_id' => Product::factory()->create(['category_id' => $robes->id])->id,
        ]);
        OrderItem::factory()->create([
            'order_id' => $order->id, 'price' => 25000,
            'product_id' => Product::factory()->create(['category_id' => $sacs->id])->id,
        ]);

        $repartition = $this->metrics()->revenueByCategory();

        $this->assertSame('Robes', $repartition[0]['category']);
        $this->assertSame(75.0, $repartition[0]['share']);
        $this->assertSame(25.0, $repartition[1]['share']);
    }

    public function test_l_entonnoir_couvre_tous_les_statuts(): void
    {
        $this->order();
        $this->order(['status' => OrderStatus::DELIVERED->value]);

        $funnel = collect($this->metrics()->orderFunnel())->keyBy('status');

        $this->assertCount(count(OrderStatus::cases()), $funnel);
        $this->assertSame(1, $funnel['pending']['count']);
        $this->assertSame(1, $funnel['delivered']['count']);
        $this->assertSame(0, $funnel['shipped']['count']);
    }

    // --- ce sur quoi on peut agir ------------------------------------------

    public function test_le_stock_faible_remonte_les_articles_en_ligne_les_plus_bas(): void
    {
        Product::factory()->create(['name' => 'Presque épuisé', 'stock' => 1]);
        Product::factory()->create(['name' => 'Bien fourni', 'stock' => 40]);
        Product::factory()->inactive()->create(['name' => 'Hors ligne', 'stock' => 0]);

        $low = $this->metrics()->lowStock(threshold: 3);

        $this->assertCount(1, $low);
        $this->assertSame('Presque épuisé', $low[0]['name']);
    }

    public function test_un_article_jamais_vendu_est_signale_comme_stagnant(): void
    {
        Product::factory()->create(['name' => 'Jamais vendu', 'stock' => 5]);

        $stagnants = $this->metrics()->stagnantProducts(sinceDays: 60);

        $this->assertSame('Jamais vendu', $stagnants[0]['name']);
        $this->assertNull($stagnants[0]['days_since_sale']);
    }

    public function test_un_article_vendu_recemment_n_est_pas_stagnant(): void
    {
        $produit = Product::factory()->create(['stock' => 5]);
        $order = $this->order();
        OrderItem::factory()->create(['order_id' => $order->id, 'product_id' => $produit->id]);

        $this->assertSame([], $this->metrics()->stagnantProducts(sinceDays: 60));
    }

    public function test_un_article_en_rupture_n_est_pas_propose_en_promotion(): void
    {
        Product::factory()->outOfStock()->create(['name' => 'Épuisé']);

        // Suggérer une promotion sur un article indisponible n'a aucun sens.
        $this->assertSame([], $this->metrics()->stagnantProducts());
    }

    public function test_les_articles_mal_notes_sont_remontes(): void
    {
        $mauvais = Product::factory()->create(['name' => 'Décevant']);
        Review::factory()->count(2)->create(['product_id' => $mauvais->id, 'rating' => 2]);

        $bon = Product::factory()->create(['name' => 'Apprécié']);
        Review::factory()->create(['product_id' => $bon->id, 'rating' => 5]);

        $mauvaises = $this->metrics()->poorlyRatedProducts(below: 3.0);

        $this->assertCount(1, $mauvaises);
        $this->assertSame('Décevant', $mauvaises[0]['name']);
        $this->assertSame(2.0, $mauvaises[0]['rating']);
    }

    // --- synthèse ------------------------------------------------------------

    public function test_la_synthese_expose_toutes_les_cles_attendues(): void
    {
        $summary = $this->metrics()->summary();

        foreach ([
            'period', 'revenue', 'revenue_change', 'orders', 'average_order_value',
            'new_customers', 'repeat_customer_rate', 'cancellation_rate',
            'abandoned_carts', 'average_rating', 'newsletter_subscribers',
        ] as $key) {
            $this->assertArrayHasKey($key, $summary);
        }
    }

    public function test_la_synthese_fonctionne_sur_une_boutique_vide(): void
    {
        $summary = $this->metrics()->summary();

        $this->assertSame(0.0, $summary['revenue']);
        $this->assertSame(0, $summary['orders']);
        $this->assertSame(0, $summary['abandoned_carts']);
    }
}
