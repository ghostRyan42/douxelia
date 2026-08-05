<?php

namespace Douxelia\CommerceBot\Data;

/**
 * Une campagne mise en file par l'hôte.
 *
 * `recipients` sert à confirmer à l'admin l'ampleur de ce qu'il vient de
 * déclencher — c'est irréversible, il doit le voir écrit.
 */
final class CampaignRef
{
    public function __construct(
        public readonly string|int $id,
        public readonly string $subject,
        public readonly int $recipients,
    ) {
    }
}
