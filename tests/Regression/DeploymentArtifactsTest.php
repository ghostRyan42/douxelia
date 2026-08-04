<?php

namespace Tests\Regression;

use PHPUnit\Framework\TestCase;

/**
 * Non-régression du déploiement : Dockerfile, compose.yml et .gitlab-ci.yml se
 * référencent mutuellement par des noms de cibles et d'images. Un renommage
 * silencieux d'un côté casse le pipeline, et l'erreur n'apparaît qu'au
 * déploiement.
 */
class DeploymentArtifactsTest extends TestCase
{
    private function read(string $path): string
    {
        $full = dirname(__DIR__, 2).'/'.$path;

        $this->assertFileExists($full, "{$path} est absent.");

        return (string) file_get_contents($full);
    }

    public function test_le_dockerfile_declare_les_deux_cibles_attendues(): void
    {
        $dockerfile = $this->read('Dockerfile');

        $this->assertMatchesRegularExpression('/^FROM .+ AS app$/m', $dockerfile);
        $this->assertMatchesRegularExpression('/^FROM .+ AS ssr$/m', $dockerfile);
    }

    public function test_la_ci_construit_exactement_ces_cibles(): void
    {
        $ci = $this->read('.gitlab-ci.yml');

        $this->assertStringContainsString('--target app', $ci);
        $this->assertStringContainsString('--target ssr', $ci);
    }

    public function test_les_noms_d_images_concordent_entre_la_ci_et_le_compose(): void
    {
        $ci = $this->read('.gitlab-ci.yml');
        $compose = $this->read('compose.yml');

        $this->assertStringContainsString('APP_IMAGE: $CI_REGISTRY_IMAGE/app', $ci);
        $this->assertStringContainsString('SSR_IMAGE: $CI_REGISTRY_IMAGE/ssr', $ci);

        $this->assertStringContainsString('${REGISTRY_IMAGE}/app:', $compose);
        $this->assertStringContainsString('${REGISTRY_IMAGE}/ssr:', $compose);
    }

    public function test_l_application_n_est_exposee_que_sur_la_boucle_locale(): void
    {
        $compose = $this->read('compose.yml');

        $this->assertStringContainsString("'127.0.0.1:\${APP_PORT:-8080}:80'", $compose);
        $this->assertStringNotContainsString("'13714:13714'", $compose);
    }

    public function test_les_secrets_et_artefacts_de_build_restent_hors_de_l_image(): void
    {
        $dockerignore = $this->read('.dockerignore');

        foreach (['.env', 'node_modules', 'vendor', 'storage/logs/*'] as $entry) {
            $this->assertStringContainsString($entry, $dockerignore, "{$entry} devrait être exclu du contexte de build.");
        }
    }

    public function test_le_bundle_ssr_est_construit_de_maniere_autonome(): void
    {
        // Sans cela, l'image SSR aurait besoin de node_modules à l'exécution.
        $this->assertStringContainsString('noExternal: true', $this->read('vite.config.js'));
    }
}
