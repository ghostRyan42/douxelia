<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Conversation\Conversation;

/**
 * Mémorise où en est chaque conversation entre deux messages.
 */
interface ConversationStore
{
    public function find(int $chatId): ?Conversation;

    public function save(Conversation $conversation): void;

    public function forget(int $chatId): void;

    /**
     * Signale un identifiant de mise à jour Telegram déjà traité.
     *
     * @return bool  true si c'est la première fois qu'on le voit.
     */
    public function markUpdateHandled(int $updateId): bool;
}
