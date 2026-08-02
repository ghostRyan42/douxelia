<?php

namespace Tests\Regression;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Non-régression du front Inertia : chaque page rendue côté serveur doit avoir
 * son composant Vue, et chaque import de composant doit pointer sur un fichier
 * existant (le système de fichiers est sensible à la casse en production).
 */
class FrontendIntegrityTest extends TestCase
{
    private function basePath(string $path = ''): string
    {
        return dirname(__DIR__, 2).($path ? '/'.ltrim($path, '/') : '');
    }

    /**
     * @return SplFileInfo[]
     */
    private function filesIn(string $directory, array $extensions): array
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->basePath($directory), RecursiveDirectoryIterator::SKIP_DOTS)
        );

        $files = [];

        foreach ($iterator as $file) {
            if ($file->isFile() && in_array($file->getExtension(), $extensions, true)) {
                $files[] = $file;
            }
        }

        return $files;
    }

    private function relative(SplFileInfo $file): string
    {
        return ltrim(str_replace($this->basePath(), '', $file->getPathname()), '/');
    }

    public function test_chaque_page_rendue_par_inertia_possede_son_composant_vue(): void
    {
        $rendered = [];

        foreach (array_merge($this->filesIn('app', ['php']), $this->filesIn('routes', ['php'])) as $file) {
            preg_match_all(
                "/Inertia::render\(\s*'([^']+)'/",
                (string) file_get_contents($file->getPathname()),
                $matches
            );

            foreach ($matches[1] as $component) {
                $rendered[$component] = $this->relative($file);
            }
        }

        $this->assertNotEmpty($rendered, 'Aucun appel à Inertia::render() détecté.');

        foreach ($rendered as $component => $source) {
            $this->assertFileExists(
                $this->basePath("resources/js/Pages/{$component}.vue"),
                "Le composant [{$component}] rendu depuis [{$source}] est introuvable."
            );
        }
    }

    public function test_tous_les_imports_de_composants_vue_resolvent_vers_un_fichier(): void
    {
        $missing = [];

        foreach ($this->filesIn('resources/js', ['vue', 'js']) as $file) {
            preg_match_all(
                "/from\s+'(@\/[^']+\.vue|\.\/[^']+\.vue|\.\.\/[^']+\.vue)'/",
                (string) file_get_contents($file->getPathname()),
                $matches
            );

            foreach ($matches[1] as $import) {
                $resolved = str_starts_with($import, '@/')
                    ? $this->basePath('resources/js/'.substr($import, 2))
                    : realpath(dirname($file->getPathname()).'/'.$import);

                if (! $resolved || ! file_exists($resolved)) {
                    $missing[] = $this->relative($file).' → '.$import;
                }
            }
        }

        $this->assertSame([], $missing, "Imports Vue non résolus :\n".implode("\n", $missing));
    }

    public function test_le_layout_racine_inertia_declare_les_directives_obligatoires(): void
    {
        $layout = file_get_contents($this->basePath('resources/views/layouts/inertia.blade.php'));

        $this->assertStringContainsString('@inertiaHead', $layout);
        $this->assertStringContainsString('@inertia', $layout);
        $this->assertStringContainsString("@vite(['resources/sass/app.scss', 'resources/js/app.js'])", $layout);
    }

    public function test_le_point_d_entree_ne_demarre_inertia_que_sur_une_page_inertia(): void
    {
        $app = file_get_contents($this->basePath('resources/js/app.js'));

        $this->assertStringContainsString('createInertiaApp', $app);
        $this->assertStringContainsString('isInertiaPage', $app);
        $this->assertStringContainsString('mountLegacyApp', $app);
    }

    public function test_le_point_d_entree_ssr_existe_et_est_declare_dans_vite(): void
    {
        $this->assertFileExists($this->basePath('resources/js/ssr.js'));

        $vite = file_get_contents($this->basePath('vite.config.js'));

        $this->assertStringContainsString("ssr: 'resources/js/ssr.js'", $vite);
    }

    public function test_aucune_donnee_n_est_transmise_aux_composants_via_json_stringify(): void
    {
        $offenders = [];

        foreach ($this->filesIn('resources/js', ['vue']) as $file) {
            if (preg_match('/:[a-z-]+="JSON\.stringify\(/', (string) file_get_contents($file->getPathname()))) {
                $offenders[] = $this->relative($file);
            }
        }

        $this->assertSame(
            [],
            $offenders,
            "Des props sont sérialisées en chaîne au lieu d'être passées telles quelles : "
                .implode(', ', $offenders)
        );
    }

    public function test_vue_router_n_est_plus_une_dependance(): void
    {
        $package = json_decode(file_get_contents($this->basePath('package.json')), true);

        $this->assertArrayNotHasKey('vue-router', $package['dependencies'] ?? []);
        $this->assertArrayNotHasKey('vue-router', $package['devDependencies'] ?? []);
    }

    public function test_inertia_est_bien_declare_cote_php_et_cote_js(): void
    {
        $composer = json_decode(file_get_contents($this->basePath('composer.json')), true);
        $package = json_decode(file_get_contents($this->basePath('package.json')), true);

        $this->assertArrayHasKey('inertiajs/inertia-laravel', $composer['require']);
        $this->assertArrayHasKey('@inertiajs/vue3', $package['dependencies']);
    }
}
