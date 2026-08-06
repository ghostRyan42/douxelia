<?php

namespace Douxelia\CommerceBot\Laravel;

use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Contracts\AdminDirectory;
use Douxelia\CommerceBot\Contracts\CatalogPort;
use Douxelia\CommerceBot\Contracts\ConversationStore;
use Douxelia\CommerceBot\Contracts\DescriptionWriter;
use Douxelia\CommerceBot\Contracts\ImageEnhancer;
use Douxelia\CommerceBot\Contracts\IntentReader;
use Douxelia\CommerceBot\Intent\ChainedIntentReader;
use Douxelia\CommerceBot\Intent\RuleBasedIntentReader;
use Douxelia\CommerceBot\Contracts\MediaStorePort;
use Douxelia\CommerceBot\Contracts\MetricsPort;
use Douxelia\CommerceBot\Contracts\NewsletterPort;
use Douxelia\CommerceBot\Contracts\PromotionPort;
use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Laravel\Adapters\CacheConversationStore;
use Douxelia\CommerceBot\Laravel\Adapters\ConfigAdminDirectory;
use Douxelia\CommerceBot\Laravel\Adapters\FilesystemMediaStore;
use Douxelia\CommerceBot\Laravel\Adapters\HttpTelegramGateway;
use Douxelia\CommerceBot\Laravel\Http\WebhookController;
use Douxelia\CommerceBot\Support\NullDescriptionWriter;
use Douxelia\CommerceBot\Support\PassthroughImageEnhancer;
use Douxelia\CommerceBot\Suggestions\SuggestionEngine;
use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Contracts\Filesystem\Factory as FilesystemFactory;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

/**
 * Branche le bot sur Laravel.
 *
 * Tout est fourni par défaut sauf CatalogPort : c'est à l'application hôte de
 * dire comment on écrit dans *son* catalogue. C'est précisément la frontière
 * qui rend le module réutilisable.
 */
final class CommerceBotServiceProvider extends ServiceProvider
{
    /**
     * Le lecteur d'intention effectivement passé au bot — règles seules, ou
     * règles puis modèle. Il se distingue du contrat `IntentReader`, que
     * l'hôte lie pour *proposer* un lecteur de secours sans l'imposer.
     */
    public const INTENT_READER = 'commerce-bot.intent-reader';

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/commerce-bot.php', 'commerce-bot');

        $this->app->singleton(AdminDirectory::class, fn (): AdminDirectory => new ConfigAdminDirectory(
            $this->normaliseAdmins(config('commerce-bot.admins', [])),
        ));

        $this->app->singleton(ConversationStore::class, fn ($app): ConversationStore => new CacheConversationStore(
            $app->make(CacheFactory::class)->store(config('commerce-bot.cache_store')),
            (int) config('commerce-bot.conversation_ttl_minutes', 60),
        ));

        $this->app->singleton(MediaStorePort::class, fn ($app): MediaStorePort => new FilesystemMediaStore(
            $app->make(FilesystemFactory::class),
            (string) config('commerce-bot.media.disk', 'public'),
            (string) config('commerce-bot.media.directory', 'products'),
        ));

        $this->app->singleton(TelegramGateway::class, fn ($app): TelegramGateway => new HttpTelegramGateway(
            $app->make(HttpFactory::class),
            (string) config('commerce-bot.telegram.token'),
            (string) config('commerce-bot.telegram.api_url', 'https://api.telegram.org'),
        ));

        // Remplaçables par l'hôte : détourage des photos, rédaction assistée.
        $this->app->bindIf(ImageEnhancer::class, PassthroughImageEnhancer::class);
        $this->app->bindIf(DescriptionWriter::class, NullDescriptionWriter::class);

        // Les règles de suggestion sont internes au module ; seuls leurs seuils
        // se règlent depuis la configuration de l'hôte.
        $this->app->singleton(SuggestionEngine::class, fn (): SuggestionEngine => new SuggestionEngine(
            (int) config('commerce-bot.suggestions.minimum_discount', 10),
            (int) config('commerce-bot.suggestions.maximum_discount', 30),
        ));

        $this->app->singleton(RuleBasedIntentReader::class);
        $this->app->singleton(self::INTENT_READER, fn ($app): ?IntentReader => $this->intentReader($app));

        $this->app->singleton(Bot::class, function ($app): Bot {
            foreach ([CatalogPort::class, MetricsPort::class, NewsletterPort::class, PromotionPort::class] as $port) {
                if (! $app->bound($port)) {
                    throw new RuntimeException(
                        "Aucune implémentation de {$port} n'est liée. "
                        ."L'application hôte doit fournir la sienne, par exemple dans un AppServiceProvider."
                    );
                }
            }

            return new Bot(
                $app->make(CatalogPort::class),
                $app->make(MediaStorePort::class),
                $app->make(TelegramGateway::class),
                $app->make(AdminDirectory::class),
                $app->make(ConversationStore::class),
                $app->make(ImageEnhancer::class),
                $app->make(DescriptionWriter::class),
                $app->make(MetricsPort::class),
                $app->make(NewsletterPort::class),
                $app->make(PromotionPort::class),
                $app->make(SuggestionEngine::class),
                $app->make(self::INTENT_READER),
            );
        });
    }

    /**
     * Les règles d'abord : gratuites, hors ligne, déterministes.
     *
     * Un modèle de langage ne prend le relais que si l'hôte en a lié un *et*
     * l'a explicitement autorisé. Par défaut, aucun appel d'inférence n'est
     * déclenché par une phrase d'administrateur.
     */
    private function intentReader(mixed $app): ?IntentReader
    {
        if (! config('commerce-bot.intent.enabled', true)) {
            return null;
        }

        $rules = $app->make(RuleBasedIntentReader::class);

        if (! config('commerce-bot.intent.model_fallback', false) || ! $app->bound(IntentReader::class)) {
            return $rules;
        }

        return new ChainedIntentReader($rules, $app->make(IntentReader::class));
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../../config/commerce-bot.php' => config_path('commerce-bot.php'),
        ], 'commerce-bot-config');

        $this->registerWebhookRoute();
    }

    /**
     * Route déclarée hors des groupes `web` et `api` : Telegram n'a ni session
     * ni jeton CSRF, et s'authentifie par un en-tête secret.
     *
     * Elle est toujours déclarée — la table de routage ne doit pas dépendre de
     * l'environnement. Sans secret configuré, le contrôleur refuse tout.
     */
    private function registerWebhookRoute(): void
    {
        Route::middleware([])
            ->post(
                trim((string) config('commerce-bot.telegram.webhook_path', 'commerce-bot/telegram'), '/'),
                WebhookController::class,
            )
            ->name('commerce-bot.webhook');
    }

    /**
     * Les identifiants Telegram sont numériques ; la configuration peut les
     * fournir en chaînes (variables d'environnement, fichier .env).
     *
     * @return array<int, string>
     */
    private function normaliseAdmins(mixed $admins): array
    {
        if (! is_array($admins)) {
            return [];
        }

        $normalised = [];

        foreach ($admins as $id => $name) {
            if (is_numeric($id)) {
                $normalised[(int) $id] = (string) $name;
            }
        }

        return $normalised;
    }
}
