<?php

namespace Tests\Regression;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Non-régression de la configuration : en production `config:cache` est actif,
 * et `env()` y renvoie null partout hors des fichiers de configuration. Tout
 * appel à `env()` dans le code applicatif est donc une panne silencieuse.
 */
class ConfigurationIntegrityTest extends TestCase
{
    private function basePath(string $path = ''): string
    {
        return dirname(__DIR__, 2).($path ? '/'.ltrim($path, '/') : '');
    }

    public function test_aucun_appel_a_env_hors_des_fichiers_de_configuration(): void
    {
        $offenders = [];

        foreach (['app', 'routes'] as $directory) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($this->basePath($directory), RecursiveDirectoryIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (! $file->isFile() || $file->getExtension() !== 'php') {
                    continue;
                }

                if (preg_match('/(?<![\w:>$])env\s*\(/', (string) file_get_contents($file->getPathname()))) {
                    $offenders[] = ltrim(str_replace($this->basePath(), '', $file->getPathname()), '/');
                }
            }
        }

        $this->assertSame(
            [],
            $offenders,
            "env() est inopérant sous `config:cache`. Passer par un fichier de config puis config(). Fichiers : "
                .implode(', ', $offenders)
        );
    }

    public function test_les_variables_utilisees_sont_documentees_dans_env_example(): void
    {
        $example = (string) file_get_contents($this->basePath('.env.example'));

        foreach (['OPENROUTER_API_KEY', 'INERTIA_SSR_ENABLED', 'INERTIA_SSR_URL', 'COMMERCE_BOT_INTENT_MODEL'] as $variable) {
            $this->assertStringContainsString(
                $variable,
                $example,
                "{$variable} est utilisée mais absente de .env.example."
            );
        }
    }
}
