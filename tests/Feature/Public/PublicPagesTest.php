<?php

namespace Tests\Feature\Public;

use App\Enums\Product_status;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\Promotion;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_racine_redirige_vers_l_accueil(): void
    {
        $this->get('/')->assertRedirect(route('home'));
    }

    public function test_l_accueil_rend_la_page_inertia_avec_ses_donnees(): void
    {
        $categories = Category::factory()->count(2)->create();

        Product::factory()->status(Product_status::TRENDING)->create(['category_id' => $categories[0]->id]);
        Product::factory()->status(Product_status::NEW_ARRIVAL)->create(['category_id' => $categories[0]->id]);
        Product::factory()->status(Product_status::FEATURED)->create(['category_id' => $categories[1]->id]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Home')
                ->has('categories', 2)
                ->has('trendingProducts', 1)
                ->has('newArrivals', 1)
                ->has('featuredProducts', 1)
                ->has('statusMap')
            );
    }

    public function test_l_accueil_expose_le_libelle_des_statuts_produits(): void
    {
        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('statusMap.new_arrival', 'Nouveau')
                ->where('statusMap.featured', 'En vedette')
            );
    }

    public function test_l_accueil_remonte_la_meilleure_offre_en_promotion(): void
    {
        $promotion = Promotion::factory()->create(['reduction_percent' => 30]);
        Product::factory()->status(Product_status::SALES)->create(['promo_id' => $promotion->id]);

        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page
                ->has('promotedProducts', 1)
                ->has('topDeal')
            );
    }

    public function test_le_catalogue_rend_les_categories_et_les_filtres(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id, 'price' => 12000, 'stock' => 4]);
        ProductDetails::factory()->create(['product_id' => $product->id, 'colors' => ['Rouge'], 'sizes' => ['S']]);

        $other = Product::factory()->create(['category_id' => $category->id, 'price' => 30000, 'stock' => 0]);
        ProductDetails::factory()->create(['product_id' => $other->id, 'colors' => ['Noir'], 'sizes' => ['L']]);

        $this->get(route('product.byCategory'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/ByCategory')
                ->has('categories', 1)
                ->has('categories.0.products', 2)
                ->has('filters')
            );
    }

    public function test_le_catalogue_transmet_les_details_produits_aux_filtres(): void
    {
        $product = Product::factory()->create();
        ProductDetails::factory()->create(['product_id' => $product->id, 'colors' => ['Rouge'], 'sizes' => ['S']]);

        $this->get(route('product.byCategory'))
            ->assertInertia(fn (Assert $page) => $page->has('categories.0.products.0.details'));
    }

    public function test_la_fiche_produit_rend_le_produit_et_ses_similaires(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        Product::factory()->count(2)->create(['category_id' => $category->id]);
        Review::factory()->create(['product_id' => $product->id]);

        $this->get(route('product.detail', $product->slug))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Detail')
                ->where('product.id', $product->id)
                ->has('product.similaires', 2)
                ->has('product.reviews', 1)
            );
    }

    public function test_la_page_de_resultats_de_recherche_rend_les_correspondances(): void
    {
        Product::factory()->create(['name' => 'Robe Rouge Élégante']);
        ProductDetails::factory()->create(['product_id' => Product::first()->id]);

        $this->get(route('integralsearch', ['q' => 'Robe']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Search')
                ->where('searchQuery', 'Robe')
                ->has('products', 1)
                ->where('totalResults', 1)
            );
    }

    public function test_la_recherche_json_renvoie_les_suggestions(): void
    {
        Product::factory()->create(['name' => 'Robe Rouge']);
        ProductDetails::factory()->create(['product_id' => Product::first()->id]);

        $this->getJson(route('search', ['q' => 'Robe']))
            ->assertOk()
            ->assertJsonStructure(['products', 'categories', 'reviews']);
    }

    public function test_la_recherche_refuse_une_requete_trop_courte(): void
    {
        $this->getJson(route('search', ['q' => 'a']))->assertStatus(400);
        $this->get(route('integralsearch', ['q' => 'a']))->assertStatus(400);
    }

    public function test_les_pages_statiques_repondent(): void
    {
        $this->get(route('aboutUs'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('AboutUs'));

        $this->get(route('condGen'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('CondUtilisation'));
    }

    public function test_les_pages_publiques_partagent_l_etat_d_authentification(): void
    {
        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.isLoggedIn', false)
                ->where('auth.user', null)
            );

        $this->actingAs($this->client())
            ->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page->where('auth.isLoggedIn', true));
    }
}
