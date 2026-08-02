<?php

namespace Tests\Feature\Client;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_peut_noter_un_produit(): void
    {
        $user = $this->client();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->postJson(route('reviews.rating'), [
                'product_id' => $product->id, 'rating' => 4, 'comment' => 'Très bien',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id, 'product_id' => $product->id, 'rating' => 4,
        ]);
    }

    public function test_un_second_avis_met_a_jour_le_premier(): void
    {
        $user = $this->client();
        $product = Product::factory()->create();
        Review::factory()->create(['user_id' => $user->id, 'product_id' => $product->id, 'rating' => 2]);

        $this->actingAs($user)->postJson(route('reviews.rating'), [
            'product_id' => $product->id, 'rating' => 5, 'comment' => 'Finalement parfait',
        ])->assertOk();

        $this->assertSame(1, Review::where('user_id', $user->id)->count());
        $this->assertSame(5, Review::first()->rating);
    }

    public function test_une_note_hors_bornes_est_refusee(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->client())
            ->postJson(route('reviews.rating'), ['product_id' => $product->id, 'rating' => 9])
            ->assertStatus(422);
    }

    public function test_un_administrateur_ne_peut_pas_deposer_d_avis(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('reviews.rating'), ['product_id' => $product->id, 'rating' => 5])
            ->assertRedirect();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_un_visiteur_ne_peut_pas_deposer_d_avis(): void
    {
        $product = Product::factory()->create();

        $this->post(route('reviews.rating'), ['product_id' => $product->id, 'rating' => 5])
            ->assertRedirect('/login');
    }
}
