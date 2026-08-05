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

    /**
     * Décision en attente de validation (remise proposée, campagne à lancer).
     *
     * Distinct d'une conversation de saisie : il n'y a pas de questionnaire,
     * seulement un oui ou un non.
     */
    public function savePending(int $chatId, array $payload): void;

    public function findPending(int $chatId): ?array;

    public function forgetPending(int $chatId): void;
}
