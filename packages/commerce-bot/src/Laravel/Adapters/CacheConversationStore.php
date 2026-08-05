<?php

namespace Douxelia\CommerceBot\Laravel\Adapters;

use Douxelia\CommerceBot\Contracts\ConversationStore;
use Douxelia\CommerceBot\Conversation\Conversation;
use Illuminate\Contracts\Cache\Repository;

/**
 * Conserve l'état des conversations dans le cache.
 *
 * Une saisie abandonnée expire d'elle-même : inutile de la nettoyer.
 */
final class CacheConversationStore implements ConversationStore
{
    public function __construct(
        private readonly Repository $cache,
        private readonly int $ttlMinutes = 60,
    ) {
    }

    public function find(int $chatId): ?Conversation
    {
        $payload = $this->cache->get($this->key($chatId));

        return is_array($payload) ? Conversation::fromArray($payload) : null;
    }

    public function save(Conversation $conversation): void
    {
        $this->cache->put(
            $this->key($conversation->chatId),
            $conversation->toArray(),
            now()->addMinutes($this->ttlMinutes),
        );
    }

    public function forget(int $chatId): void
    {
        $this->cache->forget($this->key($chatId));
    }

    public function markUpdateHandled(int $updateId): bool
    {
        // `add` est atomique : il ne réussit que si la clé n'existait pas.
        return $this->cache->add('commerce-bot:update:'.$updateId, true, now()->addHours(6));
    }

    public function savePending(int $chatId, array $payload): void
    {
        $this->cache->put($this->pendingKey($chatId), $payload, now()->addMinutes($this->ttlMinutes));
    }

    public function findPending(int $chatId): ?array
    {
        $payload = $this->cache->get($this->pendingKey($chatId));

        return is_array($payload) ? $payload : null;
    }

    public function forgetPending(int $chatId): void
    {
        $this->cache->forget($this->pendingKey($chatId));
    }

    private function key(int $chatId): string
    {
        return 'commerce-bot:conversation:'.$chatId;
    }

    private function pendingKey(int $chatId): string
    {
        return 'commerce-bot:pending:'.$chatId;
    }
}
