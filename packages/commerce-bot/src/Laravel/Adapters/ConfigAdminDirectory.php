<?php

namespace Douxelia\CommerceBot\Laravel\Adapters;

use Douxelia\CommerceBot\Contracts\AdminDirectory;

/**
 * Liste d'autorisation lue dans la configuration.
 *
 * Format attendu : [identifiant Telegram => nom lisible].
 */
final class ConfigAdminDirectory implements AdminDirectory
{
    /**
     * @param  array<int|string, string>  $admins
     */
    public function __construct(private readonly array $admins)
    {
    }

    public function isAuthorised(int $telegramUserId): bool
    {
        return array_key_exists($telegramUserId, $this->admins);
    }

    public function nameOf(int $telegramUserId): ?string
    {
        return $this->admins[$telegramUserId] ?? null;
    }
}
