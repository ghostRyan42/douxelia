<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiDescriptionTest extends TestCase
{
    use RefreshDatabase;

    private const ENDPOINT = 'https://openrouter.ai/api/v1/chat/completions';

    public function test_une_description_produit_est_generee(): void
    {
        Http::fake([
            self::ENDPOINT => Http::response([
                'choices' => [['message' => ['content' => 'Une robe élégante et légère.']]],
            ]),
        ]);

        $this->actingAs($this->admin())
            ->postJson(route('ai.prod_desc'), ['product_name' => 'Robe Émeraude', 'category' => 'Robes'])
            ->assertOk()
            ->assertJson(['description' => 'Une robe élégante et légère.']);

        Http::assertSent(fn ($request) => str_contains($request['messages'][0]['content'], 'Robe Émeraude'));
    }

    public function test_une_description_de_categorie_est_generee(): void
    {
        Http::fake([
            self::ENDPOINT => Http::response([
                'choices' => [['message' => ['content' => 'Notre sélection de sacs.']]],
            ]),
        ]);

        $this->actingAs($this->admin())
            ->postJson(route('ai.categ_desc'), ['category_name' => 'Sacs'])
            ->assertOk()
            ->assertJson(['description' => 'Notre sélection de sacs.']);
    }

    public function test_une_reponse_vide_retourne_un_texte_de_repli(): void
    {
        Http::fake([self::ENDPOINT => Http::response([])]);

        $this->actingAs($this->admin())
            ->postJson(route('ai.prod_desc'), ['product_name' => 'Robe'])
            ->assertOk()
            ->assertJson(['description' => 'Pas de description générée']);
    }

    public function test_une_erreur_du_fournisseur_est_remontee(): void
    {
        Http::fake([self::ENDPOINT => Http::response('quota dépassé', 500)]);

        $this->actingAs($this->admin())
            ->postJson(route('ai.prod_desc'), ['product_name' => 'Robe'])
            ->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_la_generation_est_reservee_aux_administrateurs(): void
    {
        Http::fake();

        $this->actingAs($this->client())
            ->post(route('ai.prod_desc'), ['product_name' => 'Robe'])
            ->assertRedirect(route('admin.login.form'));

        Http::assertNothingSent();
    }
}
