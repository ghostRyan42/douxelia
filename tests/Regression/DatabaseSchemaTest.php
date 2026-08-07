<?php

namespace Tests\Regression;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Non-régression du schéma : les migrations doivent rester exécutables sur
 * SQLite comme sur MySQL, et les colonnes dont dépend le code doivent exister
 * avec les bonnes valeurs par défaut.
 */
class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public static function expectedTables(): array
    {
        return array_map(fn ($table) => [$table], [
            'users', 'user_details', 'sessions',
            'categories', 'products', 'product_details', 'product_images', 'product_status',
            'orders', 'order_items', 'payments', 'transactions',
            'carts', 'favorites', 'reviews', 'promotions',
            'configs', 'constants', 'messages', 'newsletters', 'notifications',
            'catalog_filters',
        ]);
    }

    #[DataProvider('expectedTables')]
    public function test_les_tables_attendues_existent(string $table): void
    {
        $this->assertTrue(Schema::hasTable($table), "La table [{$table}] est absente.");
    }

    public function test_les_colonnes_lues_par_le_code_existent_sur_les_utilisateurs(): void
    {
        foreach (['is_admin', 'is_active', 'last_name', 'isNewsLetter', 'newsletter_token'] as $column) {
            $this->assertTrue(Schema::hasColumn('users', $column), "users.{$column} est absente.");
        }
    }

    public function test_le_statut_des_produits_est_bien_cree_avec_sa_valeur_par_defaut(): void
    {
        $this->assertTrue(Schema::hasColumn('products', 'status'));

        $category = Category::factory()->create();

        $id = DB::table('products')->insertGetId([
            'category_id' => $category->id,
            'name' => 'Sans statut',
            'slug' => 'sans-statut',
            'price' => 1000,
            'stock' => 1,
            'code' => 'CODE-1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame('inactive', DB::table('products')->find($id)->status);
    }

    public function test_une_commande_peut_etre_creee_sans_statut_explicite(): void
    {
        $user = User::factory()->create();

        $id = DB::table('orders')->insertGetId([
            'user_id' => $user->id,
            'total_price' => 1000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame(OrderStatus::PENDING->value, DB::table('orders')->find($id)->status);
    }

    public function test_une_categorie_peut_etre_creee_sans_image(): void
    {
        $id = DB::table('categories')->insertGetId([
            'name' => 'Sans image',
            'slug' => 'sans-image',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertNull(DB::table('categories')->find($id)->image);
    }

    public function test_le_pays_par_defaut_des_coordonnees_client_est_correctement_echappe(): void
    {
        $user = User::factory()->create();

        $id = DB::table('user_details')->insertGetId([
            'user_id' => $user->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame("Côte d'Ivoire", DB::table('user_details')->find($id)->country);
    }

    public function test_plusieurs_configurations_peuvent_partager_la_meme_valeur(): void
    {
        DB::table('configs')->insert([
            ['label' => 'first_banner', 'numero' => '1', 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'preloader', 'numero' => '1', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->assertSame(2, DB::table('configs')->where('numero', '1')->count());
    }

    public function test_les_tailles_et_couleurs_sont_stockees_en_json(): void
    {
        $product = Product::factory()->create();

        $product->details()->create(['sizes' => ['S', 'M'], 'colors' => ['Rouge']]);

        $this->assertSame(['S', 'M'], $product->fresh()->details->sizes);
        $this->assertSame(['Rouge'], $product->fresh()->details->colors);
    }

    public function test_les_filtres_catalogue_ont_leur_schema_complet(): void
    {
        foreach (['key', 'label', 'source', 'type', 'options', 'is_active', 'is_multiple', 'position'] as $column) {
            $this->assertTrue(
                Schema::hasColumn('catalog_filters', $column),
                "catalog_filters.{$column} est absente."
            );
        }
    }

    public function test_une_commande_porte_la_trace_du_stock_retire(): void
    {
        // Sans cette colonne, valider deux fois la même commande retirerait
        // le stock deux fois.
        $this->assertTrue(Schema::hasColumn('orders', 'stock_applied_at'));
        $this->assertNull(Order::factory()->create()->stock_applied_at);
    }

    public function test_la_suppression_d_une_commande_emporte_ses_lignes(): void
    {
        $order = Order::factory()->create();
        $order->orderItems()->create([
            'product_id' => Product::factory()->create()->id,
            'quantity' => 1,
            'price' => 1000,
        ]);

        $order->delete();

        $this->assertDatabaseCount('order_items', 0);
    }
}
