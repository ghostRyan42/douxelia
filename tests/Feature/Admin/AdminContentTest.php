<?php

namespace Tests\Feature\Admin;

use App\Models\Config;
use App\Models\Message;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    private function actingAsAdmin(): static
    {
        return $this->actingAs($this->admin());
    }

    // --- Promotions -------------------------------------------------------

    public function test_une_promotion_peut_etre_creee(): void
    {
        $this->actingAsAdmin()
            ->post(route('promotions.store'), [
                'libelle' => 'Soldes d\'été',
                'reduction_percent' => 30,
                'date_start' => now()->toDateString(),
                'date_end' => now()->addWeek()->toDateString(),
                'is_active' => '1',
            ])
            ->assertRedirect(route('promotions.index'));

        $this->assertDatabaseHas('promotions', ['libelle' => "Soldes d'été", 'reduction_percent' => 30]);
    }

    public function test_une_promotion_peut_etre_activee_ou_desactivee(): void
    {
        $promotion = Promotion::factory()->create(['is_active' => true]);

        $this->actingAsAdmin()->post(route('admin.promotions.toggle', $promotion->id));

        $this->assertFalse((bool) $promotion->fresh()->is_active);
    }

    public function test_une_promotion_peut_etre_consultee_et_supprimee(): void
    {
        $promotion = Promotion::factory()->create();

        $this->actingAsAdmin()->get(route('promotions.show', $promotion->id))->assertOk();
        $this->actingAsAdmin()->get(route('promotions.edit', $promotion->id))->assertOk();

        $this->actingAsAdmin()
            ->delete(route('promotions.destroy', $promotion->id))
            ->assertRedirect(route('promotions.index'));

        $this->assertDatabaseMissing('promotions', ['id' => $promotion->id]);
    }

    public function test_appliquer_une_promotion_change_le_prix_affiche(): void
    {
        $promotion = Promotion::factory()->create(['reduction_percent' => 50]);
        $product = Product::factory()->create(['price' => 40000]);

        $this->actingAsAdmin()->put(route('promotions.update', $promotion->id), [
            'libelle' => $promotion->libelle,
            'reduction_percent' => 50,
            'date_start' => now()->toDateString(),
            'date_end' => now()->addWeek()->toDateString(),
            'is_active' => '1',
            'products_to_add' => json_encode([$product->id]),
        ]);

        $this->assertEquals(20000, $product->fresh()->reduce_price);
    }

    // --- Avis -------------------------------------------------------------

    public function test_les_avis_sont_listes_et_consultables(): void
    {
        $review = Review::factory()->create();

        $this->actingAsAdmin()->get(route('reviews.index'))->assertOk();
        $this->actingAsAdmin()->get(route('reviews.show', $review))->assertOk();
        $this->actingAsAdmin()->get(route('reviews.edit', $review))->assertOk();
    }

    public function test_un_avis_peut_etre_supprime(): void
    {
        $review = Review::factory()->create();

        $this->actingAsAdmin()
            ->delete(route('reviews.destroy', $review))
            ->assertRedirect(route('reviews.index'));

        $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
    }

    // --- Messages ---------------------------------------------------------

    public function test_les_messages_sont_listes_avec_leurs_compteurs(): void
    {
        Message::factory()->count(3)->create();

        $this->actingAsAdmin()
            ->get(route('messages.index'))
            ->assertOk()
            ->assertViewHas('totalMessages', 3)
            ->assertViewHas('todayMessages', 3);
    }

    public function test_les_messages_peuvent_etre_recherches(): void
    {
        Message::factory()->create(['nom' => 'Awa Koné']);
        Message::factory()->create(['nom' => 'Bilal Traoré']);

        $this->actingAsAdmin()
            ->get(route('messages.index', ['search' => 'Koné']))
            ->assertOk()
            ->assertViewHas('messages', fn ($messages) => $messages->total() === 1);
    }

    public function test_un_message_peut_etre_consulte_et_supprime(): void
    {
        $message = Message::factory()->create();

        $this->actingAsAdmin()->get(route('messages.show', $message->id))->assertOk();

        $this->actingAsAdmin()
            ->delete(route('messages.destroy', $message->id))
            ->assertRedirect(route('messages.index'));

        $this->assertDatabaseMissing('messages', ['id' => $message->id]);
    }

    public function test_un_message_inexistant_renvoie_vers_la_liste(): void
    {
        $this->actingAsAdmin()
            ->get(route('messages.show', 999))
            ->assertRedirect(route('messages.index'))
            ->assertSessionHas('error');
    }

    // --- Configurations ---------------------------------------------------

    public function test_les_configurations_peuvent_etre_mises_a_jour_en_lot(): void
    {
        Config::factory()->create(['label' => 'first_banner', 'numero' => '1']);
        Config::factory()->create(['label' => 'preloader', 'numero' => '1']);

        $this->actingAsAdmin()
            ->post(route('configurations.updateAll'), [
                'configurations' => ['first_banner' => '2', 'preloader' => '1'],
            ])
            ->assertRedirect(route('configurations.index'))
            ->assertSessionHas('success');

        $this->assertSame('2', Config::where('label', 'first_banner')->first()->numero);
    }

    public function test_une_valeur_de_configuration_vide_est_refusee(): void
    {
        Config::factory()->create(['label' => 'first_banner', 'numero' => '1']);

        $this->actingAsAdmin()
            ->post(route('configurations.updateAll'), ['configurations' => ['first_banner' => '']])
            ->assertRedirect(route('configurations.index'))
            ->assertSessionHas('error');

        $this->assertSame('1', Config::where('label', 'first_banner')->first()->numero);
    }

    public function test_les_configurations_alimentent_les_pages_publiques(): void
    {
        Config::factory()->create(['label' => 'service_description', 'numero' => 'Notre promesse']);

        $this->get(route('home'))
            ->assertInertia(fn ($page) => $page->where('siteConfig.service_description', 'Notre promesse'));
    }
}
