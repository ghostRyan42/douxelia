<?php

namespace Douxelia\CommerceBot\Tests\Unit;

use Douxelia\CommerceBot\Data\MetricsSnapshot;
use Douxelia\CommerceBot\Suggestions\SuggestionEngine;
use PHPUnit\Framework\TestCase;

class SuggestionEngineTest extends TestCase
{
    private function snapshot(array $overrides = []): MetricsSnapshot
    {
        $defaults = [
            'days' => 30,
            'revenue' => 200000.0,
            'revenueChange' => 10.0,
            'orders' => 8,
            'averageOrderValue' => 25000.0,
            'abandonedCarts' => 0,
            'topProducts' => [],
            'stagnantProducts' => [],
            'lowStock' => [],
        ];

        return new MetricsSnapshot(...array_merge($defaults, $overrides));
    }

    /**
     * @return list<string>
     */
    private function titles(MetricsSnapshot $snapshot): array
    {
        return array_map(
            static fn ($suggestion): string => $suggestion->title,
            (new SuggestionEngine())->from($snapshot),
        );
    }

    public function test_une_boutique_en_bonne_sante_ne_recoit_aucune_proposition(): void
    {
        $this->assertSame([], $this->titles($this->snapshot()));
    }

    public function test_des_articles_qui_dorment_declenchent_une_proposition_de_remise(): void
    {
        $suggestions = (new SuggestionEngine())->from($this->snapshot([
            'stagnantProducts' => [
                ['id' => 1, 'name' => 'Sac oublié', 'stock' => 7, 'days_since_sale' => 90],
            ],
        ]));

        $this->assertSame('Déstocker les articles qui dorment', $suggestions[0]->title);
        $this->assertNotNull($suggestions[0]->promotion);
        $this->assertSame([1], $suggestions[0]->promotion->productIds);
    }

    public function test_la_remise_augmente_avec_l_anciennete(): void
    {
        $recent = (new SuggestionEngine())->from($this->snapshot([
            'stagnantProducts' => [['id' => 1, 'name' => 'A', 'stock' => 2, 'days_since_sale' => 35]],
        ]));

        $ancien = (new SuggestionEngine())->from($this->snapshot([
            'stagnantProducts' => [['id' => 2, 'name' => 'B', 'stock' => 2, 'days_since_sale' => 120]],
        ]));

        $this->assertLessThan(
            $ancien[0]->promotion->discountPercent,
            $recent[0]->promotion->discountPercent,
        );
    }

    public function test_la_remise_reste_dans_les_bornes_configurees(): void
    {
        $engine = new SuggestionEngine(minimumDiscount: 15, maximumDiscount: 25);

        $faible = $engine->from($this->snapshot([
            'stagnantProducts' => [['id' => 1, 'name' => 'A', 'stock' => 1, 'days_since_sale' => 31]],
        ]));

        $fort = $engine->from($this->snapshot([
            'stagnantProducts' => [['id' => 2, 'name' => 'B', 'stock' => 1, 'days_since_sale' => 900]],
        ]));

        $this->assertSame(15, $faible[0]->promotion->discountPercent);
        $this->assertSame(25, $fort[0]->promotion->discountPercent);
    }

    public function test_un_article_jamais_vendu_est_traite_comme_dormant_de_longue_date(): void
    {
        $suggestions = (new SuggestionEngine())->from($this->snapshot([
            'stagnantProducts' => [['id' => 1, 'name' => 'Jamais vendu', 'stock' => 3, 'days_since_sale' => null]],
        ]));

        $this->assertSame(30, $suggestions[0]->promotion->discountPercent);
    }

    public function test_au_plus_cinq_articles_entrent_dans_une_remise(): void
    {
        $stagnants = [];
        foreach (range(1, 12) as $i) {
            $stagnants[] = ['id' => $i, 'name' => "Article {$i}", 'stock' => 1, 'days_since_sale' => 60];
        }

        $suggestions = (new SuggestionEngine())->from($this->snapshot(['stagnantProducts' => $stagnants]));

        $this->assertCount(5, $suggestions[0]->promotion->productIds);
    }

    public function test_une_activite_atone_suggere_une_campagne(): void
    {
        $suggestions = (new SuggestionEngine())->from($this->snapshot(['orders' => 0, 'revenue' => 0.0, 'revenueChange' => null]));

        $campagne = array_values(array_filter($suggestions, static fn ($s) => $s->suggestsCampaign));

        $this->assertNotEmpty($campagne);
        $this->assertStringContainsString('Aucune commande', $campagne[0]->rationale);
    }

    public function test_une_activite_en_progression_ne_suggere_pas_de_campagne(): void
    {
        $this->assertNotContains('Annoncer les nouveautés', $this->titles($this->snapshot(['revenueChange' => 25.0])));
    }

    public function test_des_paniers_abandonnes_nombreux_sont_signales(): void
    {
        $this->assertContains('Récupérer les paniers abandonnés', $this->titles($this->snapshot(['abandonedCarts' => 5])));
    }

    public function test_un_ou_deux_paniers_abandonnes_ne_declenchent_rien(): void
    {
        $this->assertNotContains('Récupérer les paniers abandonnés', $this->titles($this->snapshot(['abandonedCarts' => 2])));
    }

    public function test_un_recul_marque_du_chiffre_est_signale(): void
    {
        $this->assertContains("Chiffre d'affaires en recul", $this->titles($this->snapshot(['revenueChange' => -40.0])));
    }

    public function test_une_variation_faible_n_est_pas_signalee_comme_un_recul(): void
    {
        $this->assertNotContains("Chiffre d'affaires en recul", $this->titles($this->snapshot(['revenueChange' => -5.0])));
    }

    public function test_les_ruptures_declenchent_un_rappel_de_reapprovisionnement(): void
    {
        $titles = $this->titles($this->snapshot([
            'lowStock' => [
                ['id' => 1, 'name' => 'Épuisé', 'stock' => 0],
                ['id' => 2, 'name' => 'Presque', 'stock' => 2],
            ],
        ]));

        $this->assertContains('Réapprovisionner', $titles);
    }

    public function test_un_stock_faible_mais_non_nul_ne_declenche_pas_de_rappel(): void
    {
        $this->assertNotContains('Réapprovisionner', $this->titles($this->snapshot([
            'lowStock' => [['id' => 1, 'name' => 'Presque', 'stock' => 2]],
        ])));
    }

    public function test_chaque_proposition_porte_sa_justification(): void
    {
        $suggestions = (new SuggestionEngine())->from($this->snapshot([
            'orders' => 0,
            'revenueChange' => null,
            'abandonedCarts' => 6,
            'stagnantProducts' => [['id' => 1, 'name' => 'A', 'stock' => 2, 'days_since_sale' => 70]],
        ]));

        $this->assertNotEmpty($suggestions);

        foreach ($suggestions as $suggestion) {
            $this->assertNotEmpty($suggestion->rationale, "« {$suggestion->title} » ne dit pas pourquoi.");
        }
    }
}
