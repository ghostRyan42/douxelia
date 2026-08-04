<?php

namespace Douxelia\CommerceBot\Data;

/**
 * Le produit tel qu'il existe chez l'hôte une fois créé.
 */
final class ProductRef
{
    public function __construct(
        public readonly string|int $id,
        public readonly string $name,
        public readonly ?string $adminUrl = null,
    ) {
    }
}
