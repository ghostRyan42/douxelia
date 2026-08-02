<?php

namespace Tests\Feature\Client;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_produit_peut_etre_ajoute_aux_favoris(): void
    {
        $user = $this->client();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->postJson(route('wishlist.add'), ['product_id' => $product->id])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('favorites', ['user_id' => $user->id, 'product_id' => $product->id]);
    }

    public function test_un_produit_peut_etre_retire_des_favoris(): void
    {
        $user = $this->client();
        $favorite = Favorite::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->postJson(route('wishlist.remove'), ['product_id' => $favorite->product_id])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('favorites', ['id' => $favorite->id]);
    }

    public function test_l_appartenance_aux_favoris_peut_etre_verifiee(): void
    {
        $user = $this->client();
        $favorite = Favorite::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->getJson(route('wishlist.check', ['product_id' => $favorite->product_id]))
            ->assertOk()
            ->assertJson(['success' => true, 'in_wishlist' => true]);
    }

    public function test_la_page_favoris_est_rendue_par_inertia(): void
    {
        $user = $this->client();
        Favorite::factory()->count(2)->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get(route('wishlist.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Favorite/Index')
                ->has('favorites', 2)
            );
    }

    public function test_le_contenu_des_favoris_est_aussi_disponible_en_json(): void
    {
        $user = $this->client();
        $favorite = Favorite::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->getJson(route('wishlist.contents'))
            ->assertOk()
            ->assertJsonCount(1, 'favorites')
            ->assertJsonPath('favorites.0.product_id', $favorite->product_id);
    }

    public function test_les_favoris_d_un_autre_client_ne_sont_pas_visibles(): void
    {
        Favorite::factory()->count(3)->create();

        $this->actingAs($this->client())
            ->getJson(route('wishlist.contents'))
            ->assertOk()
            ->assertJsonCount(0, 'favorites');
    }
}
