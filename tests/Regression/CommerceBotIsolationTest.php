<?php

namespace Tests\Regression;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Non-régression de l'isolation du module.
 *
 * Le package est destiné à être extrait dans son propre dépôt puis réutilisé
 * par d'autres boutiques. Tant qu'il vit dans ce dépôt, rien n'empêche
 * mécaniquement d'y appeler une classe de l'application — et la dérive ne se
 * verrait qu'au moment de l'extraction, trop tard.
 */
class CommerceBotIsolationTest extends TestCase
{
    private function packagePath(string $sub = ''): string
    {
        return dirname(__DIR__, 2).'/packages/commerce-bot'.($sub ? '/'.$sub : '');
    }

    /**
     * @return list<\SplFileInfo>
     */
    private function sources(string $directory): array
    {
        $path = $this->packagePath($directory);

        if (! is_dir($path)) {
            return [];
        }

        $files = [];

        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS)) as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $files[] = $file;
            }
        }

        return $files;
    }

    private function relative(\SplFileInfo $file): string
    {
        return ltrim(str_replace($this->packagePath(), '', $file->getPathname()), '/');
    }

    public function test_le_package_ne_reference_aucune_classe_de_l_application(): void
    {
        $offenders = [];

        foreach ($this->sources('src') as $file) {
            if (preg_match('/\bApp\\\\(Models|Http|Enums|Services|Providers|Notifications|Mail)\\\\/', (string) file_get_contents($file->getPathname()))) {
                $offenders[] = $this->relative($file);
            }
        }

        $this->assertSame(
            [],
            $offenders,
            "Le package doit rester extractible : passer par un port plutôt que par une classe de l'application. Fichiers : "
                .implode(', ', $offenders)
        );
    }

    public function test_le_coeur_du_package_ne_depend_pas_de_laravel(): void
    {
        $offenders = [];

        foreach ($this->sources('src') as $file) {
            // Le pont Laravel a le droit — c'est sa raison d'être.
            if (str_starts_with($this->relative($file), 'src/Laravel/')) {
                continue;
            }

            if (preg_match('/\b(Illuminate|Symfony)\\\\/', (string) file_get_contents($file->getPathname()))) {
                $offenders[] = $this->relative($file);
            }
        }

        $this->assertSame(
            [],
            $offenders,
            'Le cœur doit rester utilisable hors Laravel. Fichiers : '.implode(', ', $offenders)
        );
    }

    public function test_le_package_declare_ses_dependances(): void
    {
        $composer = json_decode((string) file_get_contents($this->packagePath('composer.json')), true);

        $this->assertSame('douxelia/commerce-bot', $composer['name']);
        $this->assertArrayHasKey('php', $composer['require']);
        $this->assertSame(['src/'], array_values($composer['autoload']['psr-4']));
    }

    public function test_la_lecture_des_phrases_reste_hors_ligne_par_defaut(): void
    {
        $rules = (string) file_get_contents($this->packagePath('src/Intent/RuleBasedIntentReader.php'));

        // Le lecteur par défaut ne doit rien appeler : c'est ce qui garantit
        // qu'un bot installé sans clé d'API fonctionne, et qu'une phrase
        // d'administrateur ne coûte rien tant que personne ne l'a décidé.
        foreach (['Http', 'curl_', 'file_get_contents', 'fsockopen'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $rules);
        }
    }

    public function test_le_recours_a_un_modele_de_langage_est_desactive_par_defaut(): void
    {
        $config = (string) file_get_contents($this->packagePath('config/commerce-bot.php'));

        $this->assertMatchesRegularExpression(
            '/COMMERCE_BOT_INTENT_MODEL\'\s*,\s*false/',
            $config,
            'Personne ne doit se mettre à payer des appels d\'inférence sans l\'avoir décidé.',
        );
    }

    public function test_l_application_fournit_bien_son_implementation_du_catalogue(): void
    {
        // Le seul contrat que le package n'implémente pas lui-même.
        $adapter = dirname(__DIR__, 2).'/app/CommerceBot/DouxeliaCatalogAdapter.php';

        $this->assertFileExists($adapter);
        $this->assertStringContainsString('implements CatalogPort', (string) file_get_contents($adapter));
    }
}
