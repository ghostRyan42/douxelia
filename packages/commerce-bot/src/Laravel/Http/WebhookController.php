<?php

namespace Douxelia\CommerceBot\Laravel\Http;

use Douxelia\CommerceBot\Bot;
use Douxelia\CommerceBot\Laravel\Jobs\HandleTelegramUpdate;
use Douxelia\CommerceBot\Telegram\Update;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Point d'entrée du webhook Telegram.
 *
 * Répond toujours 200 dès que le jeton est valide : une erreur applicative ne
 * doit pas faire redélivrer indéfiniment la même mise à jour par Telegram.
 */
final class WebhookController
{
    public function __invoke(Request $request): Response
    {
        $expected = (string) config('commerce-bot.telegram.webhook_secret');

        // `secret_token` transmis à setWebhook ; Telegram le renvoie en en-tête.
        if ($expected === '' || ! hash_equals($expected, (string) $request->header('X-Telegram-Bot-Api-Secret-Token'))) {
            return response('', 403);
        }

        $update = Update::fromPayload($request->all());

        if ($update === null) {
            // Type de mise à jour non géré : on acquitte pour que Telegram
            // cesse de la représenter.
            return response('', 200);
        }

        if (config('commerce-bot.queue', true)) {
            HandleTelegramUpdate::dispatch($update);
        } else {
            app(Bot::class)->handle($update);
        }

        return response('', 200);
    }
}
