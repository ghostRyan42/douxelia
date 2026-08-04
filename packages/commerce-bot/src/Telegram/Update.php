<?php

namespace Douxelia\CommerceBot\Telegram;

/**
 * Une mise à jour Telegram, réduite à ce dont le bot a besoin.
 *
 * On ne modélise pas l'API entière : seulement les messages texte, les images
 * et les appuis sur les boutons.
 */
final class Update
{
    private function __construct(
        public readonly int $id,
        public readonly int $chatId,
        public readonly int $userId,
        public readonly ?string $text = null,
        public readonly ?string $fileId = null,
        public readonly bool $fileIsCompressed = false,
        public readonly ?string $callbackId = null,
        public readonly ?string $callbackData = null,
    ) {
    }

    public static function fromPayload(array $payload): ?self
    {
        $id = $payload['update_id'] ?? null;

        if (! is_int($id)) {
            return null;
        }

        if (isset($payload['callback_query'])) {
            return self::fromCallback($id, $payload['callback_query']);
        }

        $message = $payload['message'] ?? $payload['edited_message'] ?? null;

        return is_array($message) ? self::fromMessage($id, $message) : null;
    }

    private static function fromCallback(int $id, array $callback): ?self
    {
        $chatId = $callback['message']['chat']['id'] ?? null;
        $userId = $callback['from']['id'] ?? null;

        if (! is_int($chatId) || ! is_int($userId)) {
            return null;
        }

        return new self(
            id: $id,
            chatId: $chatId,
            userId: $userId,
            callbackId: (string) ($callback['id'] ?? ''),
            callbackData: $callback['data'] ?? null,
        );
    }

    private static function fromMessage(int $id, array $message): ?self
    {
        $chatId = $message['chat']['id'] ?? null;
        $userId = $message['from']['id'] ?? null;

        if (! is_int($chatId) || ! is_int($userId)) {
            return null;
        }

        [$fileId, $compressed] = self::extractFile($message);

        return new self(
            id: $id,
            chatId: $chatId,
            userId: $userId,
            // La légende d'une photo est un message comme un autre.
            text: $message['text'] ?? $message['caption'] ?? null,
            fileId: $fileId,
            fileIsCompressed: $compressed,
        );
    }

    /**
     * @return array{0: string|null, 1: bool}
     */
    private static function extractFile(array $message): array
    {
        // Une image envoyée en « document » garde sa résolution d'origine ;
        // envoyée en « photo », Telegram la recompresse.
        $document = $message['document'] ?? null;

        if (is_array($document) && str_starts_with((string) ($document['mime_type'] ?? ''), 'image/')) {
            return [$document['file_id'] ?? null, false];
        }

        $photos = $message['photo'] ?? null;

        if (is_array($photos) && $photos !== []) {
            // Telegram range les tailles de la plus petite à la plus grande.
            $largest = $photos[array_key_last($photos)];

            return [$largest['file_id'] ?? null, true];
        }

        return [null, false];
    }

    public function isCommand(): bool
    {
        return $this->text !== null && str_starts_with($this->text, '/');
    }

    /**
     * `/nouveau produit` → `nouveau`. Le suffixe `@nom_du_bot` ajouté dans les
     * groupes est retiré.
     */
    public function command(): ?string
    {
        if (! $this->isCommand()) {
            return null;
        }

        $first = explode(' ', ltrim((string) $this->text, '/'))[0];

        return strtolower(explode('@', $first)[0]);
    }

    public function hasFile(): bool
    {
        return $this->fileId !== null;
    }

    public function isCallback(): bool
    {
        return $this->callbackId !== null;
    }
}
