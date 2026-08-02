<?php

namespace Tests\Feature\Client;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_peut_ajouter_un_produit_au_panier(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['stock' => 10]);

        $this->actingAs($user)
            ->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertOk()
            ->assertJson(['success' => true, 'cart_count' => 2]);

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2,
        ]);
    }

    public function test_ajouter_deux_fois_le_meme_produit_cumule_les_quantites(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['stock' => 10]);

        $this->actingAs($user)->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 1]);
        $this->actingAs($user)->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 3]);

        $this->assertSame(1, Cart::where('user_id', $user->id)->count());
        $this->assertSame(4, Cart::where('user_id', $user->id)->sum('quantity'));
    }

    public function test_les_variantes_taille_couleur_creent_des_lignes_distinctes(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['stock' => 10]);

        $this->actingAs($user)->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 1, 'size' => 'S', 'color' => 'Rouge',
        ]);
        $this->actingAs($user)->postJson(route('cart.add'), [
            'product_id' => $product->id, 'quantity' => 1, 'size' => 'M', 'color' => 'Rouge',
        ]);

        $this->assertSame(2, Cart::where('user_id', $user->id)->count());
    }

    public function test_le_stock_insuffisant_est_refuse(): void
    {
        $product = Product::factory()->create(['stock' => 1]);

        $this->actingAs($this->client())
            ->postJson(route('cart.add'), ['product_id' => $product->id, 'quantity' => 5])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertDatabaseCount('carts', 0);
    }

    public function test_l_ajout_valide_ses_donnees(): void
    {
        $this->actingAs($this->client())
            ->postJson(route('cart.add'), ['product_id' => 999, 'quantity' => 0])
            ->assertStatus(422);
    }

    public function test_la_quantite_d_une_ligne_peut_etre_modifiee(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['stock' => 10]);
        $line = Cart::factory()->create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($user)
            ->postJson(route('cart.update-quantity'), ['cart_id' => $line->id, 'quantity' => 4])
            ->assertOk()
            ->assertJson(['success' => true, 'cart_count' => 4]);

        $this->assertSame(4, $line->fresh()->quantity);
    }

    public function test_la_modification_de_quantite_respecte_le_stock(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['stock' => 2]);
        $line = Cart::factory()->create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 1]);

        $this->actingAs($user)
            ->postJson(route('cart.update-quantity'), ['cart_id' => $line->id, 'quantity' => 9])
            ->assertStatus(422);

        $this->assertSame(1, $line->fresh()->quantity);
    }

    public function test_une_ligne_peut_etre_retiree(): void
    {
        $user = $this->client();
        $line = Cart::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->postJson(route('cart.remove'), ['cart_id' => $line->id])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('carts', ['id' => $line->id]);
    }

    public function test_un_client_ne_peut_pas_supprimer_la_ligne_d_un_autre(): void
    {
        $line = Cart::factory()->create();

        $this->actingAs($this->client())
            ->postJson(route('cart.remove'), ['cart_id' => $line->id])
            ->assertStatus(500);

        $this->assertDatabaseHas('carts', ['id' => $line->id]);
    }

    public function test_le_compteur_du_panier_est_expose_en_json(): void
    {
        $user = $this->client();
        Cart::factory()->create(['user_id' => $user->id, 'quantity' => 3]);

        $this->actingAs($user)
            ->getJson(route('cart.count'))
            ->assertOk()
            ->assertJson(['success' => true, 'cart_count' => 3]);
    }

    public function test_la_page_panier_est_rendue_par_inertia(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['price' => 10000]);
        Cart::factory()->create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Cart/Index')
                ->has('cartDetails', 1)
                ->where('subtotal', 20000)
            );
    }

    public function test_le_contenu_du_panier_est_aussi_disponible_en_json(): void
    {
        $user = $this->client();
        $product = Product::factory()->create(['price' => 5000]);
        Cart::factory()->create(['user_id' => $user->id, 'product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($user)
            ->getJson(route('cart.contents'))
            ->assertOk()
            ->assertJsonPath('subtotal', 10000)
            ->assertJsonCount(1, 'cartDetails')
            ->assertJsonPath('cartDetails.0.product_name', $product->name);
    }
}
