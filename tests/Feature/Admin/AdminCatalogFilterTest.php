<?php

namespace Tests\Feature\Admin;

use App\Models\CatalogFilter;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminCatalogFilterTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): static
    {
        return $this->actingAs($this->admin());
    }

    public function test_la_liste_des_filtres_est_accessible(): void
    {
        CatalogFilter::factory()->create(['label' => 'Couleur']);

        $this->actingAsAdmin()
            ->get(route('catalog-filters.index'))
            ->assertOk()
            ->assertSee('Couleur');
    }

    public function test_un_filtre_peut_etre_cree(): void
    {
        $this->actingAsAdmin()
            ->post(route('catalog-filters.store'), [
                'key' => 'matiere',
                'label' => 'Matière',
                'source' => CatalogFilter::SOURCE_CUSTOM,
                'options' => "Coton\nSoie\n\nLin",
                'position' => 7,
                'is_active' => '1',
                'is_multiple' => '1',
            ])
            ->assertRedirect(route('catalog-filters.index'))
            ->assertSessionHas('success');

        $filter = CatalogFilter::where('key', 'matiere')->first();

        $this->assertNotNull($filter);
        $this->assertSame(['Coton', 'Soie', 'Lin'], $filter->options);
        $this->assertSame('options', $filter->type);
    }

    public function test_le_type_est_deduit_de_la_source(): void
    {
        $this->actingAsAdmin()->post(route('catalog-filters.store'), [
            'key' => 'prix',
            'label' => 'Prix',
            'source' => CatalogFilter::SOURCE_PRICE,
        ]);

        $this->assertSame('range', CatalogFilter::where('key', 'prix')->first()->type);
    }

    public function test_la_cle_doit_etre_unique_et_normalisee(): void
    {
        CatalogFilter::factory()->create(['key' => 'couleur']);

        $this->actingAsAdmin()
            ->post(route('catalog-filters.store'), [
                'key' => 'couleur', 'label' => 'Couleur', 'source' => CatalogFilter::SOURCE_COLOR,
            ])
            ->assertSessionHasErrors('key');

        $this->actingAsAdmin()
            ->post(route('catalog-filters.store'), [
                'key' => 'Ma Clé !', 'label' => 'Couleur', 'source' => CatalogFilter::SOURCE_COLOR,
            ])
            ->assertSessionHasErrors('key');
    }

    public function test_une_source_inconnue_est_refusee(): void
    {
        $this->actingAsAdmin()
            ->post(route('catalog-filters.store'), [
                'key' => 'marque', 'label' => 'Marque', 'source' => 'inventee',
            ])
            ->assertSessionHasErrors('source');
    }

    public function test_un_filtre_peut_etre_modifie(): void
    {
        $filter = CatalogFilter::factory()->create(['key' => 'couleur', 'label' => 'Couleur']);

        $this->actingAsAdmin()->get(route('catalog-filters.edit', $filter))->assertOk();

        $this->actingAsAdmin()
            ->put(route('catalog-filters.update', $filter), [
                'key' => 'couleur',
                'label' => 'Teinte',
                'source' => CatalogFilter::SOURCE_COLOR,
                'position' => 3,
                'is_active' => '1',
            ])
            ->assertRedirect(route('catalog-filters.index'));

        $filter->refresh();

        $this->assertSame('Teinte', $filter->label);
        $this->assertSame(3, $filter->position);
    }

    public function test_un_filtre_peut_etre_active_et_desactive(): void
    {
        $filter = CatalogFilter::factory()->create(['is_active' => true]);

        $this->actingAsAdmin()->post(route('catalog-filters.toggle', $filter));
        $this->assertFalse($filter->fresh()->is_active);

        $this->actingAsAdmin()->post(route('catalog-filters.toggle', $filter));
        $this->assertTrue($filter->fresh()->is_active);
    }

    public function test_un_filtre_peut_etre_supprime(): void
    {
        $filter = CatalogFilter::factory()->create();

        $this->actingAsAdmin()
            ->delete(route('catalog-filters.destroy', $filter))
            ->assertRedirect(route('catalog-filters.index'));

        $this->assertDatabaseMissing('catalog_filters', ['id' => $filter->id]);
    }

    public function test_les_filtres_par_defaut_peuvent_etre_restaures(): void
    {
        $this->actingAsAdmin()
            ->post(route('catalog-filters.restore-defaults'))
            ->assertRedirect(route('catalog-filters.index'));

        $this->assertSame(
            collect(CatalogFilter::defaults())->pluck('key')->all(),
            CatalogFilter::orderBy('position')->pluck('key')->all()
        );
    }

    public function test_la_configuration_de_l_admin_se_reflete_dans_la_boutique(): void
    {
        $category = Category::factory()->create();

        foreach ([['Rouge', 'S'], ['Bleu', 'M']] as [$color, $size]) {
            $product = Product::factory()->create(['category_id' => $category->id]);
            ProductDetails::factory()->create([
                'product_id' => $product->id, 'colors' => [$color], 'sizes' => [$size],
            ]);
        }

        $this->actingAsAdmin()->post(route('catalog-filters.store'), [
            'key' => 'couleur',
            'label' => 'Nuance',
            'source' => CatalogFilter::SOURCE_COLOR,
            'position' => 1,
            'is_active' => '1',
            'is_multiple' => '1',
        ]);

        $this->get(route('product.byCategory'))
            ->assertInertia(fn (Assert $page) => $page
                ->has('filters', 1)
                ->where('filters.0.label', 'Nuance')
            );
    }

    public function test_desactiver_un_filtre_le_retire_de_la_boutique(): void
    {
        $product = Product::factory()->create();
        ProductDetails::factory()->create(['product_id' => $product->id]);

        $filter = CatalogFilter::factory()->create(['key' => 'couleur', 'source' => CatalogFilter::SOURCE_COLOR]);
        $this->actingAsAdmin()->post(route('catalog-filters.toggle', $filter));

        $this->get(route('product.byCategory'))
            ->assertInertia(fn (Assert $page) => $page->has('filters', 0));
    }
}
