<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Telegram
    |--------------------------------------------------------------------------
    |
    | `webhook_secret` est le `secret_token` passé à setWebhook. Telegram le
    | renvoie dans l'en-tête X-Telegram-Bot-Api-Secret-Token à chaque appel :
    | c'est la seule chose qui distingue Telegram d'un inconnu qui aurait
    | trouvé l'URL.
    |
    */

    'telegram' => [
        'token' => env('TELEGRAM_BOT_TOKEN'),
        'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET'),
        'webhook_path' => env('TELEGRAM_WEBHOOK_PATH', 'commerce-bot/telegram'),
        'api_url' => env('TELEGRAM_API_URL', 'https://api.telegram.org'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Administrateurs autorisés
    |--------------------------------------------------------------------------
    |
    | Identifiant Telegram => nom lisible. Un bot est trouvable par n'importe
    | qui : hors de cette liste, aucune commande n'est exécutée.
    |
    | Format de TELEGRAM_ADMINS : « 123456:Awa,987654:Bilal ».
    |
    */

    'admins' => array_reduce(
        array_filter(explode(',', (string) env('TELEGRAM_ADMINS', ''))),
        static function (array $admins, string $entry): array {
            [$id, $name] = array_pad(explode(':', trim($entry), 2), 2, null);

            if (is_numeric($id)) {
                $admins[(int) $id] = $name !== null ? trim($name) : 'Administrateur';
            }

            return $admins;
        },
        [],
    ),

    /*
    |--------------------------------------------------------------------------
    | Traitement des mises à jour
    |--------------------------------------------------------------------------
    |
    | Le téléchargement d'une image et la rédaction assistée peuvent dépasser
    | le délai d'attente de Telegram. En file d'attente, le webhook acquitte
    | immédiatement et le travail se fait dans le worker.
    |
    */

    'queue' => (bool) env('COMMERCE_BOT_QUEUE', true),

    'cache_store' => env('COMMERCE_BOT_CACHE_STORE'),

    'conversation_ttl_minutes' => (int) env('COMMERCE_BOT_CONVERSATION_TTL', 60),

    /*
    |--------------------------------------------------------------------------
    | Suggestions commerciales
    |--------------------------------------------------------------------------
    |
    | Bornes de la remise proposée pour déstocker : en dessous du minimum une
    | remise n'incite personne, au-dessus du maximum elle abîme la marge.
    |
    */

    'suggestions' => [
        'minimum_discount' => (int) env('COMMERCE_BOT_MIN_DISCOUNT', 10),
        'maximum_discount' => (int) env('COMMERCE_BOT_MAX_DISCOUNT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compréhension des phrases libres
    |--------------------------------------------------------------------------
    |
    | Des règles écrites lisent les formulations courantes : gratuites, hors
    | ligne, et toujours identiques d'un appel à l'autre.
    |
    | `model_fallback` autorise un second lecteur — fourni par l'hôte, via une
    | liaison de IntentReader — à reprendre les phrases que les règles n'ont
    | pas comprises. Désactivé par défaut : personne ne doit se mettre à payer
    | des appels d'inférence, ni à en dépendre, sans l'avoir décidé.
    |
    */

    'intent' => [
        'enabled' => (bool) env('COMMERCE_BOT_INTENT', true),
        'model_fallback' => (bool) env('COMMERCE_BOT_INTENT_MODEL', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rangement des images
    |--------------------------------------------------------------------------
    */

    'media' => [
        'disk' => env('COMMERCE_BOT_MEDIA_DISK', 'public'),
        'directory' => env('COMMERCE_BOT_MEDIA_DIRECTORY', 'products'),
    ],

];
