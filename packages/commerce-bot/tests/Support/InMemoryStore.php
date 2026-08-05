<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\ConversationStore;
use Douxelia\CommerceBot\Conversation\Conversation;

final class InMemoryStore implements ConversationStore
{
    /** @var array<int, Conversation> */
    private array $conversations = [];

    /** @var array<int, true> */
    private array $handledUpdates = [];

    /** @var array<int, array> */
    private array $pending = [];

    public function find(int $chatId): ?Conversation
    {
        return $this->conversations[$chatId] ?? null;
    }

    public function save(Conversation $conversation): void
    {
        $this->conversations[$conversation->chatId] = $conversation;
    }

    public function forget(int $chatId): void
    {
        unset($this->conversations[$chatId]);
    }

    public function markUpdateHandled(int $updateId): bool
    {
        if (isset($this->handledUpdates[$updateId])) {
            return false;
        }

        $this->handledUpdates[$updateId] = true;

        return true;
    }

    public function savePending(int $chatId, array $payload): void
    {
        $this->pending[$chatId] = $payload;
    }

    public function findPending(int $chatId): ?array
    {
        return $this->pending[$chatId] ?? null;
    }

    public function forgetPending(int $chatId): void
    {
        unset($this->pending[$chatId]);
    }
}
