<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\AdminDirectory;

final class StaticAdmins implements AdminDirectory
{
    public function __construct(private readonly array $admins = [42 => 'Awa'])
    {
    }

    public function isAuthorised(int $telegramUserId): bool
    {
        return isset($this->admins[$telegramUserId]);
    }

    public function nameOf(int $telegramUserId): ?string
    {
        return $this->admins[$telegramUserId] ?? null;
    }
}
