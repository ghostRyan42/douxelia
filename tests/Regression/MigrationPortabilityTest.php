<?php

namespace Tests\Regression;

use Illuminate\Database\MySqlConnection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\MySqlGrammar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Non-régression des migrations : elles doivent produire du SQL valide aussi
 * bien sur SQLite (tests, développement) que sur MySQL (production).
 *
 * Les tests SQLite « réels » sont couverts par DatabaseSchemaTest, qui rejoue
 * l'intégralité des migrations avant chaque cas. Ici on vérifie en plus la
 * génération du SQL MySQL, hors connexion, et on interdit les tournures qui
 * ont déjà cassé la portabilité par le passé.
 */
class MigrationPortabilityTest extends TestCase
{
    use RefreshDatabase;

    private function migrationFiles(): array
    {
        return glob(database_path('migrations/*.php')) ?: [];
    }

    private function mysqlConnection(): MySqlConnection
    {
        $connection = new MySqlConnection(fn () => null, 'douxelia');
        $connection->setSchemaGrammar(new MySqlGrammar($connection));

        return $connection;
    }

    public function test_les_migrations_ont_bien_ete_jouees_sur_le_moteur_courant(): void
    {
        // La CI rejoue cette suite sur SQLite *et* sur MySQL : les migrations
        // doivent aboutir sur les deux.
        $this->assertContains(DB::connection()->getDriverName(), ['sqlite', 'mysql', 'mariadb']);
        $this->assertTrue(Schema::hasTable('products'));
        $this->assertNotEmpty($this->migrationFiles());
    }

    public function test_aucune_migration_n_utilise_change_dans_un_schema_create(): void
    {
        $offenders = [];

        foreach ($this->migrationFiles() as $path) {
            $source = (string) file_get_contents($path);

            // Chaque bloc `Schema::create(...)` s'arrête à son premier `});`.
            if (! preg_match_all('/Schema::create\(.*?\}\);/s', $source, $blocks)) {
                continue;
            }

            foreach ($blocks[0] as $block) {
                if (str_contains($block, '->change()')) {
                    $offenders[] = basename($path);
                }
            }
        }

        $this->assertSame(
            [],
            $offenders,
            "`->change()` dans un `Schema::create` : la colonne n'est pas créée sur SQLite. Fichiers : "
                .implode(', ', $offenders)
        );
    }

    public function test_aucune_valeur_par_defaut_ne_contient_une_apostrophe_echappee_a_la_main(): void
    {
        $offenders = [];

        foreach ($this->migrationFiles() as $path) {
            // ->default("... \' ...") : l'antislash n'est pas interprété par SQLite.
            if (preg_match('/->default\(\s*"[^"]*\\\\\'/', (string) file_get_contents($path))) {
                $offenders[] = basename($path);
            }
        }

        $this->assertSame(
            [],
            $offenders,
            'Une apostrophe doit être doublée dans un DB::raw(), pas échappée par un antislash. Fichiers : '
                .implode(', ', $offenders)
        );
    }

    public function test_une_valeur_par_defaut_avec_apostrophe_produit_du_sql_equilibre_sur_les_deux_moteurs(): void
    {
        foreach (['mysql' => $this->mysqlConnection(), DB::connection()->getDriverName() => DB::connection()] as $driver => $connection) {
            $blueprint = new Blueprint($connection, 'portabilite');
            $blueprint->create();
            $blueprint->id();
            $blueprint->string('country')->default(DB::raw("'Côte d''Ivoire'"));

            $sql = implode(' ', $blueprint->toSql());

            $this->assertStringContainsString("'Côte d''Ivoire'", $sql, $driver);
            $this->assertSame(0, substr_count($sql, "'") % 2, "SQL déséquilibré sur {$driver} : {$sql}");
        }
    }

    public function test_les_colonnes_enum_sont_compilables_sur_les_deux_moteurs(): void
    {
        foreach (['mysql' => $this->mysqlConnection(), DB::connection()->getDriverName() => DB::connection()] as $driver => $connection) {
            $blueprint = new Blueprint($connection, 'portabilite_enum');
            $blueprint->create();
            $blueprint->id();
            $blueprint->enum('status', ['pending', 'paid', 'canceled'])->default('pending');

            $sql = implode(' ', $blueprint->toSql());

            $this->assertStringContainsString('pending', $sql, $driver);
        }
    }

    public function test_toutes_les_migrations_declarent_une_methode_de_retour_arriere(): void
    {
        $offenders = [];

        foreach ($this->migrationFiles() as $path) {
            if (! str_contains((string) file_get_contents($path), 'function down')) {
                $offenders[] = basename($path);
            }
        }

        $this->assertSame([], $offenders, 'Migrations sans down() : '.implode(', ', $offenders));
    }
}
