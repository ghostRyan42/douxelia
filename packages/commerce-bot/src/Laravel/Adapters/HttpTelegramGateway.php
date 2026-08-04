<?php

namespace Douxelia\CommerceBot\Laravel\Adapters;

use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Telegram\Keyboard;
use Illuminate\Http\Client\Factory as HttpFactory;
use RuntimeException;

/**
 * Appelle l'API Telegram par HTTP.
 */
final class HttpTelegramGateway implements TelegramGateway
{
    public function __construct(
        private readonly HttpFactory $http,
        private readonly string $token,
        private readonly string $apiUrl = 'https://api.telegram.org',
    ) {
    }

    public function sendMessage(int $chatId, string $text, ?Keyboard $keyboard = null): void
    {
        $payload = ['chat_id' => $chatId, 'text' => $text];

        if ($keyboard !== null) {
            $payload['reply_markup'] = json_encode($keyboard->toInlineMarkup());
        }

        $this->call('sendMessage', $payload);
    }

    public function answerCallback(string $callbackId, ?string $notice = null): void
    {
        $this->call('answerCallbackQuery', array_filter([
            'callback_query_id' => $callbackId,
            'text' => $notice,
        ]));
    }

    public function downloadFile(string $fileId): string
    {
        // L'API donne d'abord un chemin, le contenu se récupère ensuite sur un
        // hôte différent.
        $file = $this->call('getFile', ['file_id' => $fileId]);
        $path = $file['result']['file_path'] ?? null;

        if (! is_string($path)) {
            throw new RuntimeException("Telegram n'a pas renvoyé de chemin pour le fichier {$fileId}.");
        }

        $response = $this->http->timeout(60)->get("{$this->apiUrl}/file/bot{$this->token}/{$path}");

        if (! $response->successful()) {
            throw new RuntimeException("Téléchargement du fichier {$fileId} impossible : HTTP {$response->status()}.");
        }

        return $response->body();
    }

    private function call(string $method, array $payload): array
    {
        $response = $this->http->timeout(30)->asForm()
            ->post("{$this->apiUrl}/bot{$this->token}/{$method}", $payload);

        if (! $response->successful()) {
            throw new RuntimeException("Appel Telegram {$method} en échec : HTTP {$response->status()} — {$response->body()}");
        }

        return $response->json() ?? [];
    }
}
