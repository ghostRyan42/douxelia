<?php

namespace Tests\Feature\CommerceBot;

use App\Models\Category;
use App\Models\Product;
use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Telegram\Update;
use Douxelia\CommerceBot\Tests\Support\SpyTelegram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Le bot, l'adaptateur Douxelia et les modèles réels, bout en bout.
 * Seul Telegram est remplacé par un double.
 */
class ProductCreationFlowTest extends TestCase
{
    use RefreshDatabase;

    private SpyTelegram $telegram;
    private Bot $bot;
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

        $this->bot = $this->app->make(Bot::class);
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

    private function fillProduct(): void
    {
        foreach ([
            $this->text('/nouveau'),
            $this->photo(),
            $this->text('Robe Émeraude'),
            $this->text('Robes'),
            $this->text('25000'),
            $this->text('4'),
            $this->text('Une robe légère pour les soirées.'),
            $this->text('S, M, L'),
            $this->text('Vert, Noir'),
        ] as $update) {
            $this->bot->handle($update);
        }
    }

    public function test_le_schema_est_construit_a_partir_des_categories_reelles(): void
    {
        $this->bot->handle($this->text('/nouveau'));
        $this->bot->handle($this->photo());
        $this->bot->handle($this->text('Robe Émeraude'));

        // Les options d'un champ à choix sont proposées en boutons.
        $labels = [];
        foreach ($this->telegram->lastKeyboard()->rows as $row) {
            foreach ($row as $button) {
                $labels[] = $button['text'];
            }
        }

        $this->assertSame(['Robes', 'Sacs'], $labels);
    }

    public function test_un_produit_complet_est_cree_en_brouillon(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('draft'));

        $product = Product::where('name', 'Robe Émeraude')->first();

        $this->assertNotNull($product);
        $this->assertSame('inactive', $product->status);
        $this->assertEquals(25000, $product->price);
        $this->assertSame(4, $product->stock);
        $this->assertSame('robe-emeraude', $product->slug);
        $this->assertSame('Robes', $product->category->name);
    }

    public function test_les_tailles_et_couleurs_sont_exploitables_par_les_filtres(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('draft'));

        $details = Product::where('name', 'Robe Émeraude')->first()->details;

        // Listes réelles, pas des chaînes JSON : sinon les filtres de la
        // boutique ne verraient rien.
        $this->assertSame(['S', 'M', 'L'], $details->sizes);
        $this->assertSame(['Vert', 'Noir'], $details->colors);
    }

    public function test_l_image_est_rangee_et_devient_l_image_principale(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('draft'));

        $product = Product::where('name', 'Robe Émeraude')->first();

        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);

        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'image_path' => $product->image,
            'is_main' => true,
        ]);
    }

    public function test_publier_rend_le_produit_visible_dans_la_boutique(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('publish'));

        $product = Product::where('name', 'Robe Émeraude')->first();

        $this->assertSame('active', $product->status);

        $this->get(route('product.detail', $product->slug))->assertOk();
    }

    public function test_rien_n_est_ecrit_tant_que_l_admin_n_a_pas_valide(): void
    {
        $this->fillProduct();

        $this->assertDatabaseCount('products', 0);
    }

    public function test_annuler_ne_laisse_aucune_trace_en_base(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('cancel'));

        $this->assertDatabaseCount('products', 0);
    }

    public function test_un_double_appui_sur_publier_ne_cree_qu_un_produit(): void
    {
        $this->fillProduct();

        $confirmation = $this->button('draft');

        $this->bot->handle($confirmation);
        // Même mise à jour redélivrée par Telegram : la déduplication doit
        // l'écarter, et la clé d'idempotence sert de second filet.
        $this->bot->handle($confirmation);

        $this->assertDatabaseCount('products', 1);
    }

    public function test_deux_produits_de_meme_nom_recoivent_des_slugs_distincts(): void
    {
        $this->fillProduct();
        $this->bot->handle($this->button('draft'));

        $this->fillProduct();
        $this->bot->handle($this->button('draft'));

        $slugs = Product::where('name', 'Robe Émeraude')->pluck('slug')->all();

        $this->assertCount(2, $slugs);
        $this->assertSame($slugs, array_unique($slugs));
    }

    public function test_un_utilisateur_non_autorise_ne_cree_rien(): void
    {
        $update = Update::fromPayload([
            'update_id' => 99,
            'message' => ['chat' => ['id' => 7], 'from' => ['id' => 999], 'text' => '/nouveau'],
        ]);

        $this->bot->handle($update);

        $this->assertTrue($this->telegram->saidSomethingContaining('réservé'));
        $this->assertDatabaseCount('products', 0);
    }
}
