<?php

namespace Douxelia\CommerceBot\Contracts;

/**
 * Qui a le droit de piloter la boutique depuis Telegram.
 *
 * Un bot Telegram est trouvable par n'importe qui : sans liste d'autorisation,
 * le premier venu crée des produits.
 */
interface AdminDirectory
{
    public function isAuthorised(int $telegramUserId): bool;

    /**
     * Nom lisible de l'administrateur, pour la journalisation et les messages.
     */
    public function nameOf(int $telegramUserId): ?string;
}
