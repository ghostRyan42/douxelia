<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminCatalogueTest extends TestCase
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

    public function test_une_categorie_peut_etre_creee(): void
    {
        $this->actingAsAdmin()
            ->post(route('categories.store'), [
                'name' => 'Robes de soirée',
                'description' => 'Nos plus belles pièces',
            ])
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => 'Robes de soirée',
            'slug' => 'robes-de-soiree',
        ]);
    }

    public function test_le_nom_de_categorie_doit_etre_unique(): void
    {
        Category::factory()->create(['name' => 'Robes']);

        $this->actingAsAdmin()
            ->post(route('categories.store'), ['name' => 'Robes'])
            ->assertSessionHasErrors('name');

        $this->assertSame(1, Category::count());
    }

    public function test_une_categorie_peut_etre_consultee_et_modifiee(): void
    {
        $category = Category::factory()->create();

        $this->actingAsAdmin()->get(route('categories.show', $category))->assertOk();
        $this->actingAsAdmin()->get(route('categories.edit', $category))->assertOk();

        $this->actingAsAdmin()
            ->put(route('categories.update', $category), [
                'name' => 'Nouveau nom',
                'description' => 'Nouvelle description',
            ])
            ->assertRedirect(route('categories.index'));

        $this->assertSame('Nouveau nom', $category->fresh()->name);
    }

    public function test_une_categorie_peut_etre_supprimee(): void
    {
        $category = Category::factory()->create();

        $this->actingAsAdmin()
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_un_produit_peut_etre_cree(): void
    {
        $category = Category::factory()->create();

        $this->actingAsAdmin()
            ->post(route('products.store'), [
                'name' => 'Robe Émeraude',
                'category_id' => $category->id,
                'description' => 'Une robe élégante',
                'price' => 45000,
                'stock' => 8,
                'status' => 'active',
                'product_status' => 'new_arrival',
                'image_url' => 'https://cdn.test/robe.jpg',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'name' => 'Robe Émeraude',
            'slug' => 'robe-emeraude',
            'category_id' => $category->id,
        ]);
    }

    public function test_deux_produits_de_meme_nom_peuvent_etre_crees(): void
    {
        $category = Category::factory()->create();

        foreach (range(1, 2) as $_) {
            $this->actingAsAdmin()->post(route('products.store'), [
                'name' => 'Robe Émeraude',
                'category_id' => $category->id,
                'price' => 30000,
                'stock' => 2,
                'product_status' => 'new_arrival',
                'image_url' => 'https://cdn.test/robe.jpg',
            ])->assertRedirect(route('products.index'));
        }

        $this->assertSame(2, Product::where('name', 'Robe Émeraude')->count());
    }

    public function test_la_creation_de_produit_valide_ses_champs(): void
    {
        $this->actingAsAdmin()
            ->post(route('products.store'), [])
            ->assertSessionHasErrors(['name', 'category_id', 'price']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_un_produit_exige_au_moins_une_image(): void
    {
        $category = Category::factory()->create();

        $this->actingAsAdmin()
            ->post(route('products.store'), [
                'name' => 'Robe sans image',
                'category_id' => $category->id,
                'price' => 1000,
                'stock' => 1,
                'product_status' => 'new_arrival',
            ])
            ->assertSessionHasErrors('images');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_les_tailles_et_couleurs_saisies_sont_enregistrees(): void
    {
        $category = Category::factory()->create();

        $this->actingAsAdmin()->post(route('products.store'), [
            'name' => 'Robe détaillée',
            'category_id' => $category->id,
            'price' => 30000,
            'stock' => 2,
            'product_status' => 'new_arrival',
            'image_url' => 'https://cdn.test/robe.jpg',
            'about' => 'Coupe droite',
            'sizes' => ['S', 'M'],
            'colors' => ['Rouge'],
        ]);

        $details = Product::first()->details;

        $this->assertNotNull($details);
        $this->assertSame('Coupe droite', $details->about);
        $this->assertSame(['S', 'M'], $details->sizes);
        $this->assertSame(['Rouge'], $details->colors);
    }

    public function test_les_tailles_saisies_alimentent_les_filtres_de_la_boutique(): void
    {
        $category = Category::factory()->create();

        foreach ([['Rouge', 'S'], ['Bleu', 'M']] as $i => [$color, $size]) {
            $this->actingAsAdmin()->post(route('products.store'), [
                'name' => "Robe {$i}",
                'category_id' => $category->id,
                'price' => 30000,
                'stock' => 2,
                'status' => 'active',
                'product_status' => 'new_arrival',
                'image_url' => 'https://cdn.test/robe.jpg',
                'sizes' => [$size],
                'colors' => [$color],
            ]);
        }

        $filters = $this->get(route('product.byCategory'))->viewData('page')['props']['filters'];
        $couleur = collect($filters)->firstWhere('key', 'couleur');

        $this->assertNotNull($couleur, 'Le filtre couleur devrait être alimenté par les produits créés en back-office.');
        $this->assertSame(
            ['Bleu', 'Rouge'],
            collect($couleur['options'])->pluck('label')->sort()->values()->all()
        );
    }

    public function test_un_article_inactif_reste_hors_du_catalogue(): void
    {
        $category = Category::factory()->create();

        Product::factory()->create(['category_id' => $category->id, 'name' => 'Robe en ligne']);
        Product::factory()->inactive()->create(['category_id' => $category->id, 'name' => 'Brouillon']);

        $categories = $this->get(route('product.byCategory'))->viewData('page')['props']['categories'];
        $noms = collect($categories)->flatMap(fn ($categorie) => collect($categorie['products'])->pluck('name'));

        $this->assertContains('Robe en ligne', $noms);
        $this->assertNotContains('Brouillon', $noms, "Un article inactif n'a pas à s'afficher dans la boutique.");
    }

    public function test_les_ecrans_produits_repondent(): void
    {
        $product = Product::factory()->create();

        $this->actingAsAdmin()->get(route('products.index'))->assertOk();
        $this->actingAsAdmin()->get(route('products.create'))->assertOk();
        $this->actingAsAdmin()->get(route('products.edit', $product))->assertOk();
    }

    public function test_un_produit_peut_etre_supprime(): void
    {
        $product = Product::factory()->create();

        $this->actingAsAdmin()
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_la_liste_des_utilisateurs_exclut_les_administrateurs(): void
    {
        User::factory()->count(2)->create();
        $this->admin();

        $this->actingAsAdmin()
            ->get(route('users.index'))
            ->assertOk()
            ->assertViewHas('users', fn ($users) => $users->total() === 2);
    }

    public function test_un_utilisateur_peut_etre_cree_depuis_le_back_office(): void
    {
        $this->actingAsAdmin()
            ->post(route('users.store'), [
                'name' => 'Awa',
                'email' => 'awa@example.test',
                'password' => 'motdepasse123',
                'password_confirmation' => 'motdepasse123',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['email' => 'awa@example.test', 'is_admin' => false]);
    }

    public function test_le_statut_d_un_utilisateur_peut_etre_bascule(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAsAdmin()->patch(route('users.toggleStatus', $user->id));

        $this->assertFalse((bool) $user->fresh()->is_active);
    }
}
