<?php

namespace Tests\Feature\CommerceBot;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Telegram\Update;
use Douxelia\CommerceBot\Tests\Support\SpyTelegram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Le bot quand l'admin décrit son produit en une phrase, avec les modèles
 * réels de la boutique derrière.
 */
class NaturalLanguageFlowTest extends TestCase
{
    use RefreshDatabase;

    private SpyTelegram $telegram;
    private int $updateId = 0;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        config([
            'commerce-bot.admins' => [42 => 'Awa'],
            'commerce-bot.telegram.token' => 'jeton-de-test',
        ]);

        $this->telegram = new SpyTelegram();
        $this->app->instance(TelegramGateway::class, $this->telegram);

        Category::factory()->create(['name' => 'Robes', 'slug' => 'robes']);
        Category::factory()->create(['name' => 'Sacs', 'slug' => 'sacs']);
    }

    private function bot(): Bot
    {
        return $this->app->make(Bot::class);
    }

    private function text(string $text): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'message' => ['chat' => ['id' => 7], 'from' => ['id' => 42], 'text' => $text],
        ]);
    }

    private function photo(): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'message' => [
                'chat' => ['id' => 7],
                'from' => ['id' => 42],
                'document' => ['file_id' => 'fichier', 'mime_type' => 'image/jpeg'],
            ],
        ]);
    }

    private function button(string $data): Update
    {
        return Update::fromPayload([
            'update_id' => ++$this->updateId,
            'callback_query' => [
                'id' => 'cb-'.$this->updateId,
                'from' => ['id' => 42],
                'data' => $data,
                'message' => ['chat' => ['id' => 7]],
            ],
        ]);
    }

    public function test_une_phrase_cree_un_produit_apres_validation(): void
    {
        $bot = $this->bot();

        $bot->handle($this->text('ajoute une robe rouge à 25 000'));
        $bot->handle($this->photo());
        // Ce que la phrase ne disait pas est demandé normalement.
        $bot->handle($this->text('4'));
        $bot->handle($this->text('-'));
        $bot->handle($this->text('S, M'));
        $bot->handle($this->text('Rouge'));

        // Aucune écriture avant l'appui sur le bouton.
        $this->assertDatabaseCount('products', 0);

        $bot->handle($this->button('draft'));

        $product = Product::where('name', 'robe rouge')->first();

        $this->assertNotNull($product);
        $this->assertSame('inactive', $product->status);
        $this->assertEquals(25000, $product->price);
        $this->assertSame(4, $product->stock);
        $this->assertSame('Robes', $product->category->name);
        $this->assertSame(['S', 'M'], $product->details->sizes);
    }

    public function test_ce_qui_est_compris_est_montre_avant_toute_ecriture(): void
    {
        $this->bot()->handle($this->text('ajoute une robe rouge à 25 000'));

        $this->assertTrue($this->telegram->saidSomethingContaining("J'ai retenu"));
        $this->assertTrue($this->telegram->saidSomethingContaining('Prix : 25000'));
        $this->assertTrue($this->telegram->saidSomethingContaining('Catégorie : Robes'));
        $this->assertDatabaseCount('products', 0);
    }

    public function test_les_tailles_deja_employees_servent_d_indice(): void
    {
        $product = Product::factory()->create();
        ProductDetails::create([
            'product_id' => $product->id,
            'sizes' => ['S', 'M', 'L'],
            'colors' => ['Rouge'],
        ]);

        $this->bot()->handle($this->text('ajoute une robe en soie, tailles S et M, et prévenir la cliente'));

        // « prévenir » n'est pas une taille de la boutique : la liste s'arrête.
        $this->assertSame(['S', 'M'], $this->app->make(\Douxelia\CommerceBot\Contracts\ConversationStore::class)
            ->find(7)->draft->get('sizes'));
    }

    // --- garde-fou sur le modèle de langage ---------------------------------

    public function test_aucun_appel_au_modele_n_est_declenche_par_defaut(): void
    {
        Http::fake();
        config(['services.openrouter.key' => 'cle-de-test']);

        // Phrase que les règles ne comprennent pas : sans autorisation
        // explicite, elle ne doit déclencher aucun appel payant.
        $this->bot()->handle($this->text('bon alors, ce serait pour le truc de tout à l\'heure'));

        Http::assertNothingSent();
        $this->assertTrue($this->telegram->saidSomethingContaining('/nouveau'));
    }

    public function test_le_modele_ne_rattrape_que_ce_que_les_regles_ratent(): void
    {
        config([
            'commerce-bot.intent.model_fallback' => true,
            'services.openrouter.key' => 'cle-de-test',
        ]);

        Http::fake([
            '*' => Http::response(['choices' => [['message' => ['content' => json_encode([
                'intent' => 'create_product',
                'values' => ['name' => 'Sac Bogolan', 'category' => 'Sacs', 'price' => 42000],
            ])]]]]),
        ]);

        $bot = $this->bot();

        // Une phrase que les règles comprennent ne consulte pas le modèle.
        $bot->handle($this->text('ajoute une robe rouge à 25 000'));
        Http::assertNothingSent();

        $bot->handle($this->text('/annuler'));
        $bot->handle($this->text('celui dont je te parlais, le sac en bogolan'));

        Http::assertSentCount(1);

        $draft = $this->app->make(\Douxelia\CommerceBot\Contracts\ConversationStore::class)->find(7)->draft;

        $this->assertSame('Sac Bogolan', $draft->get('name'));
        $this->assertSame('Sacs', $draft->get('category'));
        $this->assertSame(42000.0, $draft->get('price'));
    }

    public function test_une_valeur_refusee_par_le_schema_est_ecartee(): void
    {
        config([
            'commerce-bot.intent.model_fallback' => true,
            'services.openrouter.key' => 'cle-de-test',
        ]);

        Http::fake([
            '*' => Http::response(['choices' => [['message' => ['content' => json_encode([
                'intent' => 'create_product',
                'values' => [
                    'name' => 'Sac Bogolan',
                    'category' => 'Chaussures',   // n'existe pas dans la boutique
                    'price' => 'pas cher',        // n'est pas un nombre
                    'inventé' => 'valeur',        // champ inconnu
                ],
            ])]]]]),
        ]);

        $this->bot()->handle($this->text('celui dont je te parlais, le sac en bogolan'));

        $draft = $this->app->make(\Douxelia\CommerceBot\Contracts\ConversationStore::class)->find(7)->draft;

        $this->assertSame('Sac Bogolan', $draft->get('name'));
        $this->assertNull($draft->get('category'));
        $this->assertNull($draft->get('price'));
        $this->assertArrayNotHasKey('inventé', $draft->values);
    }

    public function test_un_fournisseur_injoignable_ne_casse_pas_le_bot(): void
    {
        config([
            'commerce-bot.intent.model_fallback' => true,
            'services.openrouter.key' => 'cle-de-test',
        ]);

        Http::fake(['*' => Http::response(null, 503)]);

        $this->bot()->handle($this->text('celui dont je te parlais, le sac en bogolan'));

        $this->assertTrue($this->telegram->saidSomethingContaining('/nouveau'));
    }
}
