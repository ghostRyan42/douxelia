<?php

namespace Douxelia\CommerceBot\Laravel\Jobs;

use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Telegram\Update;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Traite une mise à jour hors du cycle de la requête.
 *
 * Telegram attend une réponse rapide et redélivre si le webhook tarde : le
 * téléchargement d'image et l'appel au rédacteur de descriptions n'ont donc
 * rien à faire dans la requête HTTP.
 */
final class HandleTelegramUpdate implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(private readonly Update $update)
    {
    }

    public function handle(Bot $bot): void
    {
        $bot->handle($this->update);
    }
}
