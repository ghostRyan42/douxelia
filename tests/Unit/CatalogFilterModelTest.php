<?php

namespace Tests\Unit;

use App\Models\CatalogFilter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogFilterModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_configuration_par_defaut_correspond_au_metier_de_la_boutique(): void
    {
        $keys = collect(CatalogFilter::defaults())->pluck('key')->all();

        $this->assertSame(
            ['couleur', 'taille', 'prix', 'disponibilite', 'promotion', 'note'],
            $keys
        );
    }

    public function test_configured_retourne_les_defauts_quand_la_table_est_vide(): void
    {
        $this->assertSame(
            collect(CatalogFilter::defaults())->pluck('key')->all(),
            CatalogFilter::configured()->pluck('key')->all()
        );
    }

    public function test_configured_ignore_les_filtres_desactives(): void
    {
        CatalogFilter::factory()->create(['key' => 'couleur', 'is_active' => true, 'position' => 1]);
        CatalogFilter::factory()->create(['key' => 'taille', 'is_active' => false, 'position' => 2]);

        $this->assertSame(['couleur'], CatalogFilter::configured()->pluck('key')->all());
    }

    public function test_tout_desactiver_masque_reellement_tous_les_filtres(): void
    {
        CatalogFilter::factory()->create(['key' => 'couleur', 'is_active' => false]);
        CatalogFilter::factory()->create(['key' => 'taille', 'is_active' => false]);

        $this->assertTrue(CatalogFilter::configured()->isEmpty());
    }

    public function test_les_options_sont_castees_en_tableau(): void
    {
        $filter = CatalogFilter::factory()->custom(['Coton', 'Lin'])->create();

        $this->assertSame(['Coton', 'Lin'], $filter->fresh()->options);
    }

    public function test_chaque_source_declare_un_type_de_rendu(): void
    {
        foreach (CatalogFilter::sources() as $key => $source) {
            $this->assertArrayHasKey('label', $source, "source {$key}");
            $this->assertContains($source['type'], ['options', 'range', 'toggle', 'rating'], "source {$key}");
        }
    }
}
