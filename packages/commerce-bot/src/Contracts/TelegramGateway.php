<?php

namespace Douxelia\CommerceBot\Contracts;

use Douxelia\CommerceBot\Telegram\Keyboard;

/**
 * Les seuls appels que le bot passe à l'API Telegram.
 *
 * Interface volontairement étroite : elle se remplace par un double en test
 * sans rien simuler du protocole.
 */
interface TelegramGateway
{
    public function sendMessage(int $chatId, string $text, ?Keyboard $keyboard = null): void;

    /**
     * Répond à l'appui sur un bouton, pour que Telegram cesse d'afficher
     * l'indicateur de chargement.
     */
    public function answerCallback(string $callbackId, ?string $notice = null): void;

    /**
     * Télécharge un fichier envoyé par l'admin.
     *
     * @return string  Le contenu binaire.
     */
    public function downloadFile(string $fileId): string;
}
