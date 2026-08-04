<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_slug_est_genere_a_la_creation(): void
    {
        $product = Product::factory()->create(['name' => 'Robe Fleurie Été']);

        $this->assertSame('robe-fleurie-ete', $product->slug);
    }

    public function test_deux_produits_de_meme_nom_recoivent_des_slugs_distincts(): void
    {
        // `products.slug` est unique : sans suffixe, la création du second
        // échouait — depuis le back-office comme depuis le bot.
        $premier = Product::factory()->create(['name' => 'Robe Fleurie']);
        $second = Product::factory()->create(['name' => 'Robe Fleurie']);
        $troisieme = Product::factory()->create(['name' => 'Robe Fleurie']);

        $this->assertSame('robe-fleurie', $premier->slug);
        $this->assertSame('robe-fleurie-2', $second->slug);
        $this->assertSame('robe-fleurie-3', $troisieme->slug);
    }

    public function test_un_nom_sans_caractere_exploitable_recoit_un_slug_de_repli(): void
    {
        $this->assertSame('produit', Product::factory()->create(['name' => '???'])->slug);
    }

    public function test_le_prix_reduit_applique_la_promotion_active(): void
    {
        $promotion = Promotion::factory()->create(['reduction_percent' => 25]);
        $product = Product::factory()->create(['price' => 20000, 'promo_id' => $promotion->id]);

        $this->assertEquals(15000, $product->fresh()->reduce_price);
    }

    public function test_le_prix_reduit_ignore_une_promotion_expiree(): void
    {
        $promotion = Promotion::factory()->expired()->create(['reduction_percent' => 25]);
        $product = Product::factory()->create(['price' => 20000, 'promo_id' => $promotion->id]);

        $this->assertEquals(20000, $product->fresh()->reduce_price);
    }

    public function test_le_prix_reduit_ignore_une_promotion_desactivee(): void
    {
        $promotion = Promotion::factory()->inactive()->create(['reduction_percent' => 25]);
        $product = Product::factory()->create(['price' => 20000, 'promo_id' => $promotion->id]);

        $this->assertEquals(20000, $product->fresh()->reduce_price);
    }

    public function test_la_note_est_la_moyenne_arrondie_des_avis(): void
    {
        $product = Product::factory()->create();

        foreach ([5, 4, 3] as $rating) {
            Review::factory()->create(['product_id' => $product->id, 'rating' => $rating]);
        }

        $this->assertSame(4.0, (float) $product->fresh()->rating);
    }

    public function test_la_note_vaut_zero_sans_avis(): void
    {
        $this->assertSame(0, Product::factory()->create()->rating);
    }

    public function test_la_repartition_des_notes_est_exprimee_en_pourcentage(): void
    {
        $product = Product::factory()->create();

        Review::factory()->count(3)->create(['product_id' => $product->id, 'rating' => 5]);
        Review::factory()->create(['product_id' => $product->id, 'rating' => 1]);

        $stats = $product->fresh()->review_stats;

        $this->assertSame(75.0, (float) $stats['5_star']);
        $this->assertSame(25.0, (float) $stats['1_star']);
        $this->assertSame(0.0, (float) $stats['3_star']);
    }

    public function test_is_favorite_depend_de_l_utilisateur_connecte(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->assertFalse($product->is_favorite);

        $this->actingAs($user);
        $product->favorites()->create(['user_id' => $user->id]);

        $this->assertTrue($product->fresh()->is_favorite);
    }

    public function test_image_url_pointe_vers_le_storage_pour_un_chemin_relatif(): void
    {
        $product = Product::factory()->create(['image' => 'products/robe.jpg']);

        $this->assertSame(asset('storage/products/robe.jpg'), $product->image_url);
    }

    public function test_image_url_conserve_une_url_absolue(): void
    {
        $product = Product::factory()->create(['image' => 'https://cdn.test/robe.jpg']);

        $this->assertSame('https://cdn.test/robe.jpg', $product->image_url);
    }
}
