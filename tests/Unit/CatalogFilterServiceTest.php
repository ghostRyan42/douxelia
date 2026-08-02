<?php

namespace Tests\Unit;

use App\Enums\Product_status;
use App\Models\CatalogFilter;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Promotion;
use App\Models\Review;
use App\Services\CatalogFilterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class CatalogFilterServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(): CatalogFilterService
    {
        return app(CatalogFilterService::class);
    }

    private function catalogue(): Collection
    {
        $robe = Product::factory()->create(['price' => 25000, 'stock' => 5]);
        ProductDetails::factory()->create([
            'product_id' => $robe->id,
            'sizes' => ['S', 'M'],
            'colors' => ['Rouge', 'Bleu'],
        ]);

        $sac = Product::factory()->create(['price' => 18000, 'stock' => 0]);
        ProductDetails::factory()->create([
            'product_id' => $sac->id,
            'sizes' => ['Unique'],
            'colors' => ['Beige'],
        ]);

        return Product::with('details')->get();
    }

    private function filterByKey(array $filters, string $key): ?array
    {
        return collect($filters)->firstWhere('key', $key);
    }

    public function test_les_filtres_par_defaut_sont_utilises_sans_configuration(): void
    {
        $filters = $this->service()->build($this->catalogue());

        $this->assertNotNull($this->filterByKey($filters, 'couleur'));
        $this->assertNotNull($this->filterByKey($filters, 'taille'));
        $this->assertNotNull($this->filterByKey($filters, 'prix'));
        $this->assertNotNull($this->filterByKey($filters, 'disponibilite'));
    }

    public function test_aucun_filtre_de_marque_statique_n_est_propose(): void
    {
        $keys = collect($this->service()->build($this->catalogue()))->pluck('key');

        $this->assertNotContains('marque', $keys);
        $this->assertNotContains('brand', $keys);
    }

    public function test_les_couleurs_proviennent_des_produits_reels(): void
    {
        $couleur = $this->filterByKey($this->service()->build($this->catalogue()), 'couleur');

        $labels = collect($couleur['options'])->pluck('label')->sort()->values()->all();

        $this->assertSame(['Beige', 'Bleu', 'Rouge'], $labels);
    }

    public function test_les_options_portent_le_nombre_de_produits(): void
    {
        $this->catalogue();

        $extra = Product::factory()->create();
        ProductDetails::factory()->create(['product_id' => $extra->id, 'colors' => ['Rouge'], 'sizes' => ['M']]);

        $couleur = $this->filterByKey($this->service()->build(Product::with('details')->get()), 'couleur');
        $rouge = collect($couleur['options'])->firstWhere('value', 'rouge');

        $this->assertSame(2, $rouge['count']);
    }

    public function test_la_fourchette_de_prix_suit_le_catalogue(): void
    {
        $prix = $this->filterByKey($this->service()->build($this->catalogue()), 'prix');

        $this->assertSame(18000, $prix['min']);
        $this->assertSame(25000, $prix['max']);
        $this->assertGreaterThan(0, $prix['step']);
    }

    public function test_la_disponibilite_distingue_stock_et_rupture(): void
    {
        $dispo = $this->filterByKey($this->service()->build($this->catalogue()), 'disponibilite');
        $options = collect($dispo['options'])->keyBy('value');

        $this->assertSame(1, $options['in-stock']['count']);
        $this->assertSame(1, $options['out-of-stock']['count']);
    }

    public function test_le_filtre_promotion_est_masque_sans_promotion(): void
    {
        $filters = $this->service()->build($this->catalogue());

        $this->assertNull($this->filterByKey($filters, 'promotion'));
    }

    public function test_le_filtre_promotion_apparait_des_qu_un_produit_est_en_promo(): void
    {
        $this->catalogue();
        $promotion = Promotion::factory()->create(['reduction_percent' => 20]);
        Product::first()->update(['promo_id' => $promotion->id]);

        $promo = $this->filterByKey($this->service()->build(Product::with('details')->get()), 'promotion');

        $this->assertNotNull($promo);
        $this->assertSame('toggle', $promo['type']);
        $this->assertSame(1, $promo['count']);
    }

    public function test_le_filtre_note_est_masque_sans_avis(): void
    {
        $this->assertNull($this->filterByKey($this->service()->build($this->catalogue()), 'note'));
    }

    public function test_le_filtre_note_apparait_avec_des_avis(): void
    {
        $products = $this->catalogue();
        Review::factory()->create(['product_id' => $products->first()->id, 'rating' => 5]);
        Review::factory()->create(['product_id' => $products->last()->id, 'rating' => 2]);

        $note = $this->filterByKey($this->service()->build(Product::with('details')->get()), 'note');

        $this->assertNotNull($note);
        $this->assertSame('rating', $note['type']);
    }

    public function test_un_filtre_avec_moins_de_deux_valeurs_est_masque(): void
    {
        $product = Product::factory()->create(['price' => 10000, 'stock' => 3]);
        ProductDetails::factory()->create(['product_id' => $product->id, 'colors' => ['Noir'], 'sizes' => ['M']]);

        $filters = $this->service()->build(Product::with('details')->get());

        $this->assertNull($this->filterByKey($filters, 'couleur'));
        $this->assertNull($this->filterByKey($filters, 'taille'));
        $this->assertNull($this->filterByKey($filters, 'prix'));
    }

    public function test_seuls_les_filtres_actifs_configures_sont_retournes(): void
    {
        CatalogFilter::factory()->create([
            'key' => 'couleur', 'label' => 'Teinte', 'source' => CatalogFilter::SOURCE_COLOR, 'position' => 1,
        ]);
        CatalogFilter::factory()->create([
            'key' => 'taille', 'source' => CatalogFilter::SOURCE_SIZE, 'is_active' => false, 'position' => 2,
        ]);

        $filters = $this->service()->build($this->catalogue());

        $this->assertCount(1, $filters);
        $this->assertSame('Teinte', $filters[0]['label']);
    }

    public function test_l_ordre_configure_est_respecte(): void
    {
        CatalogFilter::factory()->create(['key' => 'prix', 'source' => CatalogFilter::SOURCE_PRICE, 'type' => 'range', 'position' => 1]);
        CatalogFilter::factory()->create(['key' => 'couleur', 'source' => CatalogFilter::SOURCE_COLOR, 'position' => 2]);

        $keys = collect($this->service()->build($this->catalogue()))->pluck('key')->all();

        $this->assertSame(['prix', 'couleur'], $keys);
    }

    public function test_un_filtre_personnalise_expose_les_valeurs_de_l_admin(): void
    {
        CatalogFilter::factory()->custom(['Coton', 'Soie'])->create(['key' => 'matiere', 'label' => 'Matière']);

        $matiere = $this->filterByKey($this->service()->build($this->catalogue()), 'matiere');

        $this->assertSame(['coton', 'soie'], collect($matiere['options'])->pluck('value')->all());
    }

    public function test_le_filtre_de_mise_en_avant_utilise_les_libelles_de_l_enum(): void
    {
        CatalogFilter::factory()->create([
            'key' => 'mise-en-avant', 'source' => CatalogFilter::SOURCE_PRODUCT_STATUS,
        ]);

        Product::factory()->status(Product_status::TRENDING)->create();
        Product::factory()->status(Product_status::FEATURED)->create();

        $filter = $this->filterByKey($this->service()->build(Product::with('details')->get()), 'mise-en-avant');
        $labels = collect($filter['options'])->pluck('label')->sort()->values()->all();

        $this->assertSame(['En vedette', 'Tendance'], $labels);
    }

    public function test_un_catalogue_vide_ne_produit_aucun_filtre(): void
    {
        $this->assertSame([], $this->service()->build(collect()));
    }

    /**
     * Le back-office enregistre les tailles/couleurs via json_encode() alors
     * que le modèle les caste déjà : la valeur relue est une chaîne JSON.
     */
    public function test_les_valeurs_stockees_en_chaine_json_sont_prises_en_compte(): void
    {
        $robe = Product::factory()->create();
        ProductDetails::factory()->create([
            'product_id' => $robe->id,
            'colors' => json_encode(['Rouge', 'Bleu']),
            'sizes' => json_encode(['S']),
        ]);

        $sac = Product::factory()->create();
        ProductDetails::factory()->create([
            'product_id' => $sac->id,
            'colors' => json_encode(['Beige']),
            'sizes' => json_encode(['L']),
        ]);

        $couleur = $this->filterByKey($this->service()->build(Product::with('details')->get()), 'couleur');

        $this->assertNotNull($couleur);
        $this->assertSame(
            ['Beige', 'Bleu', 'Rouge'],
            collect($couleur['options'])->pluck('label')->sort()->values()->all()
        );
    }
}
